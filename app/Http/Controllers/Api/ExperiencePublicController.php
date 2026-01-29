<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExperiencePublicController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->input('page', 1));
        $perPage = max(1, min(50, (int) $request->input('per_page', 12)));
        $offset = ($page - 1) * $perPage;

        $query = DB::table('experiences as e')
            ->leftJoin('vendors as v', 'v.id', '=', 'e.vendor_id')
            ->leftJoin('experience_types as t', 't.id', '=', 'e.type_id')
            ->where('e.status', 'published');

        if ($request->filled('q')) {
            $q = '%' . strtolower($request->input('q')) . '%';
            $query->where(function ($sub) use ($q) {
                $sub->whereRaw('lower(e.title) like ?', [$q])
                    ->orWhereRaw('lower(e.description) like ?', [$q])
                    ->orWhereRaw('lower(e.location_name) like ?', [$q])
                    ->orWhereRaw('lower(e.address) like ?', [$q]);
            });
        }

        if ($request->filled('location')) {
            $location = '%' . strtolower($request->input('location')) . '%';
            $query->whereRaw('lower(e.location_name) like ?', [$location]);
        }

        if ($request->filled('min_price')) {
            $query->where('e.base_price', '>=', (float) $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('e.base_price', '<=', (float) $request->input('max_price'));
        }

        if ($request->filled('type')) {
            $type = $request->input('type');
            if (is_numeric($type)) {
                $query->where('e.type_id', (int) $type);
            } else {
                $query->where('t.code', $type);
            }
        }

        if ($request->filled('vibe')) {
            $vibe = $request->input('vibe');
            $query->whereExists(function ($sub) use ($vibe) {
                $sub->select(DB::raw(1))
                    ->from('experience_experience_vibes as ev')
                    ->join('experience_vibes as vv', 'vv.id', '=', 'ev.vibe_id')
                    ->whereColumn('ev.experience_id', 'e.id')
                    ->where(function ($filter) use ($vibe) {
                        if (is_numeric($vibe)) {
                            $filter->where('ev.vibe_id', (int) $vibe);
                        } else {
                            $filter->where('vv.code', $vibe);
                        }
                    });
            });
        }

        if ($request->filled('date')) {
            $date = $request->input('date');
            $query->whereExists(function ($sub) use ($date) {
                $sub->select(DB::raw(1))
                    ->from('experience_slots as s')
                    ->whereColumn('s.experience_id', 'e.id')
                    ->whereDate('s.start_at', $date)
                    ->where('s.status', 'open')
                    ->whereRaw('(s.capacity_total - s.capacity_booked) > 0');
            });
        }

        $total = (clone $query)->count('e.id');

        $experiences = $query
            ->orderByDesc('e.created_at')
            ->offset($offset)
            ->limit($perPage)
            ->select([
                'e.id',
                'e.title',
                'e.location_name',
                'e.base_price',
                'e.currency',
                'e.cover_media_url',
                'e.booking_mode',
                'e.can_have_cashback',
                'e.cashback_percentage',
                'e.can_have_miles',
                DB::raw("(select coalesce(avg(ev.rating_value),0) from experience_user_events ev where ev.experience_id = e.id and ev.event_type = 'rate' and ev.rating_value is not null) as avg_rating"),
                DB::raw("(select coalesce(count(*),0) from experience_user_events ev where ev.experience_id = e.id and ev.event_type = 'rate' and ev.rating_value is not null) as ratings_count"),
                'v.id as vendor_id',
                'v.business_name as vendor_name',
                'v.logo as vendor_logo',
                't.id as type_id',
                't.code as type_code',
                't.name as type_name',
                't.icon as type_icon',
            ])
            ->get();

        $experienceIds = $experiences->pluck('id')->all();
        $vibeMap = $this->vibesByExperience($experienceIds);

        $data = $experiences->map(function ($row) use ($vibeMap) {
            return [
                'id' => $row->id,
                'title' => $row->title,
                'location_name' => $row->location_name,
                'base_price' => (float) $row->base_price,
                'currency' => $row->currency,
                'cover_media_url' => $row->cover_media_url,
                'booking_mode' => $row->booking_mode ?? 'slot',
                'can_have_cashback' => (bool) $row->can_have_cashback,
                'cashback_percentage' => $row->cashback_percentage !== null ? (float) $row->cashback_percentage : null,
                'can_have_miles' => (bool) $row->can_have_miles,
                'avg_rating' => (float) ($row->avg_rating ?? 0),
                'ratings_count' => (int) ($row->ratings_count ?? 0),
                'vendor' => [
                    'id' => $row->vendor_id,
                    'name' => $row->vendor_name,
                    'logo' => $row->vendor_logo,
                ],
                'type' => $row->type_id ? [
                    'id' => $row->type_id,
                    'code' => $row->type_code,
                    'name' => $row->type_name,
                    'icon' => $row->type_icon,
                ] : null,
                'vibes' => $vibeMap[$row->id] ?? [],
            ];
        });

        return response()->json([
            'data' => $data,
            'meta' => [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => (int) ceil($total / $perPage),
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $experience = DB::table('experiences as e')
            ->leftJoin('vendors as v', 'v.id', '=', 'e.vendor_id')
            ->leftJoin('experience_types as t', 't.id', '=', 'e.type_id')
            ->where('e.status', 'published')
            ->where('e.id', $id)
            ->select([
                'e.*',
                'v.business_name as vendor_name',
                'v.logo as vendor_logo',
                'v.email as vendor_email',
                'v.phone as vendor_phone',
                't.code as type_code',
                't.name as type_name',
                't.icon as type_icon',
                DB::raw("(select coalesce(avg(ev.rating_value),0) from experience_user_events ev where ev.experience_id = e.id and ev.event_type = 'rate' and ev.rating_value is not null) as avg_rating"),
                DB::raw("(select coalesce(count(*),0) from experience_user_events ev where ev.experience_id = e.id and ev.event_type = 'rate' and ev.rating_value is not null) as ratings_count"),
            ])
            ->first();

        if (!$experience) {
            return response()->json(['message' => 'Experience not found'], 404);
        }

        $tags = DB::table('experience_tags as t')
            ->join('experience_categories as c', 'c.id', '=', 't.category_id')
            ->where('t.experience_id', $id)
            ->select('c.type', 'c.code', 'c.label')
            ->get();

        $vibes = DB::table('experience_experience_vibes as ev')
            ->join('experience_vibes as v', 'v.id', '=', 'ev.vibe_id')
            ->where('ev.experience_id', $id)
            ->select('v.id', 'v.code', 'v.name', 'v.icon', 'v.cover_image')
            ->orderBy('v.sort_order')
            ->orderBy('v.name')
            ->get();

        $policy = DB::table('experience_policy as ep')
            ->join('cancellation_policies as p', 'p.id', '=', 'ep.policy_id')
            ->where('ep.experience_id', $id)
            ->select('p.id', 'p.name', 'p.cancel_before_hours', 'p.refund_percent', 'p.voucher_instead', 'p.voucher_validity_days', 'p.notes')
            ->first();

        $gallery = [];
        if (!empty($experience->gallery_media_json)) {
            $decoded = json_decode($experience->gallery_media_json, true);
            $gallery = is_array($decoded) ? $decoded : [];
        }

        return response()->json([
            'id' => $experience->id,
            'title' => $experience->title,
            'description' => $experience->description,
            'base_price' => (float) $experience->base_price,
            'currency' => $experience->currency,
            'location_name' => $experience->location_name,
            'address' => $experience->address,
            'lat' => $experience->lat,
            'lng' => $experience->lng,
            'cover_media_url' => $experience->cover_media_url,
            'gallery' => $gallery,
            'booking_mode' => $experience->booking_mode ?? 'slot',
            'can_have_cashback' => (bool) $experience->can_have_cashback,
            'cashback_percentage' => $experience->cashback_percentage !== null ? (float) $experience->cashback_percentage : null,
            'can_have_miles' => (bool) $experience->can_have_miles,
            'avg_rating' => (float) ($experience->avg_rating ?? 0),
            'ratings_count' => (int) ($experience->ratings_count ?? 0),
            'vendor' => [
                'id' => $experience->vendor_id,
                'name' => $experience->vendor_name,
                'logo' => $experience->vendor_logo,
                'email' => $experience->vendor_email,
                'phone' => $experience->vendor_phone,
            ],
            'type' => $experience->type_id ? [
                'id' => $experience->type_id,
                'code' => $experience->type_code,
                'name' => $experience->type_name,
                'icon' => $experience->type_icon,
            ] : null,
            'vibes' => $vibes,
            'tags' => $tags,
            'policy' => $policy,
        ]);
    }

    public function slots(Request $request, int $id): JsonResponse
    {
        $experience = DB::table('experiences')->where('id', $id)->where('status', 'published')->first();
        if (!$experience) {
            return response()->json(['message' => 'Experience not found'], 404);
        }

        $from = $request->input('from');
        $to = $request->input('to');

        $query = DB::table('experience_slots')
            ->where('experience_id', $id)
            ->where('status', 'open');

        if ($from) {
            $query->where('start_at', '>=', $from);
        }
        if ($to) {
            $query->where('start_at', '<=', $to);
        }

        $slots = $query
            ->orderBy('start_at')
            ->get()
            ->map(function ($slot) use ($experience) {
                $capacityAvailable = max(0, (int) $slot->capacity_total - (int) $slot->capacity_booked);
                $price = $slot->price_override ?? $experience->base_price;
                return [
                    'id' => $slot->id,
                    'start_at' => $slot->start_at,
                    'end_at' => $slot->end_at,
                    'capacity_total' => (int) $slot->capacity_total,
                    'capacity_booked' => (int) $slot->capacity_booked,
                    'capacity_available' => $capacityAvailable,
                    'price' => (float) $price,
                    'status' => $slot->status,
                ];
            });

        return response()->json(['slots' => $slots]);
    }

    public function addons(int $id): JsonResponse
    {
        $experience = DB::table('experiences')->where('id', $id)->where('status', 'published')->first();
        if (!$experience) {
            return response()->json(['message' => 'Experience not found'], 404);
        }

        $addons = DB::table('experience_addons')
            ->where('experience_id', $id)
            ->where('active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'description', 'price', 'max_qty']);

        return response()->json(['addons' => $addons]);
    }

    public function categories(): JsonResponse
    {
        $rows = DB::table('experience_categories')
            ->where('active', true)
            ->orderBy('type')
            ->orderBy('sort_order')
            ->orderBy('label')
            ->get(['id', 'type', 'code', 'label']);

        $occasions = $rows->where('type', 'occasion')->values();
        $curatedDays = $rows->where('type', 'curated_day')->values();

        return response()->json([
            'occasions' => $occasions,
            'curated_days' => $curatedDays,
        ]);
    }

    public function types(): JsonResponse
    {
        $types = DB::table('experience_types')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'code', 'name', 'description', 'icon']);

        return response()->json(['types' => $types]);
    }

    public function vibes(): JsonResponse
    {
        $vibes = DB::table('experience_vibes')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'code', 'name', 'description', 'icon', 'cover_image']);

        return response()->json(['vibes' => $vibes]);
    }

    public function availableTables(Request $request, int $experienceId): JsonResponse
    {
        $data = $request->validate([
            'slot_id' => ['required', 'integer', 'exists:experience_slots,id'],
            'guests_count' => ['required', 'integer', 'min:1'],
        ]);

        $experience = DB::table('experiences')
            ->select('id', 'booking_mode', 'status')
            ->where('id', $experienceId)
            ->where('status', 'published')
            ->first();

        if (!$experience) {
            return response()->json(['message' => 'Experience not found'], 404);
        }

        if ($experience->booking_mode !== 'table') {
            return response()->json(['message' => 'Experience is not table-based'], 400);
        }

        $slot = DB::table('experience_slots')->select('id', 'experience_id')->where('id', $data['slot_id'])->first();
        if (!$slot || (int) $slot->experience_id !== (int) $experienceId) {
            return response()->json(['error' => 'Slot does not belong to this experience.'], 404);
        }

        $now = now();
        $tables = DB::table('experience_slot_table_inventory as i')
            ->join('experience_venue_tables as t', 't.id', '=', 'i.table_id')
            ->leftJoin('experience_booking_tables as bt', function ($join) use ($data) {
                $join->on('bt.table_id', '=', 't.id')
                    ->where('bt.slot_id', '=', $data['slot_id'])
                    ->whereIn('bt.status', ['paid', 'used']);
            })
            ->leftJoin('experience_table_holds as th', function ($join) use ($data, $now) {
                $join->on('th.table_id', '=', 't.id')
                    ->where('th.slot_id', '=', $data['slot_id'])
                    ->where('th.status', '=', 'held')
                    ->where('th.expires_at', '>', $now);
            })
            ->where('i.slot_id', $data['slot_id'])
            ->where('i.available', true)
            ->where('t.active', true)
            ->where('t.max_capacity', '>=', $data['guests_count'])
            ->where('t.min_capacity', '<=', $data['guests_count'])
            ->whereNull('bt.id')
            ->whereNull('th.id')
            ->orderBy('t.zone')
            ->orderBy('t.table_code')
            ->select('t.id', 't.table_code', 't.name', 't.zone', 't.min_capacity', 't.max_capacity')
            ->get();

        return response()->json(['tables' => $tables]);
    }

    private function vibesByExperience(array $experienceIds): array
    {
        if (empty($experienceIds)) {
            return [];
        }

        $rows = DB::table('experience_experience_vibes as ev')
            ->join('experience_vibes as v', 'v.id', '=', 'ev.vibe_id')
            ->whereIn('ev.experience_id', $experienceIds)
            ->select('ev.experience_id', 'v.id', 'v.code', 'v.name', 'v.icon')
            ->orderBy('v.sort_order')
            ->orderBy('v.name')
            ->get();

        $map = [];
        foreach ($rows as $row) {
            $map[$row->experience_id] ??= [];
            $map[$row->experience_id][] = [
                'id' => $row->id,
                'code' => $row->code,
                'name' => $row->name,
                'icon' => $row->icon,
            ];
        }

        return $map;
    }
}
