<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Setting;
use App\Services\Payments\ExperiencePaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class ExperienceController extends Controller
{
    private function resolveCategoryIds(array $codes, string $type): array
    {
        if (!Schema::hasTable('experience_categories')) {
            return [];
        }

        return DB::table('experience_categories')
            ->where('type', $type)
            ->whereIn('code', $codes)
            ->pluck('id')
            ->map(fn ($v) => (int) $v)
            ->all();
    }

    private function syncTags(int $experienceId, array $categoryIds): void
    {
        if (!Schema::hasTable('experience_tags')) {
            return;
        }

        DB::table('experience_tags')->where('experience_id', $experienceId)->delete();
        $payload = [];
        foreach ($categoryIds as $categoryId) {
            $payload[] = [
                'experience_id' => $experienceId,
                'category_id' => $categoryId,
                'created_at' => now(),
            ];
        }
        if (!empty($payload)) {
            DB::table('experience_tags')->insert($payload);
        }
    }

    private function syncVibes(int $experienceId, array $vibeIds): void
    {
        if (!Schema::hasTable('experience_experience_vibes')) {
            return;
        }

        DB::table('experience_experience_vibes')->where('experience_id', $experienceId)->delete();
        $payload = [];
        foreach ($vibeIds as $vibeId) {
            $payload[] = [
                'experience_id' => $experienceId,
                'vibe_id' => $vibeId,
                'created_at' => now(),
            ];
        }
        if (!empty($payload)) {
            DB::table('experience_experience_vibes')->insert($payload);
        }
    }

    public function index(Request $request): JsonResponse
    {
        if (!Schema::hasTable('experiences')) {
            return response()->json(['error' => 'Experiences table not found'], 400);
        }

        $query = DB::table('experiences as e')
            ->leftJoin('vendors as v', 'v.id', '=', 'e.vendor_id');

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('e.title', 'ilike', "%{$search}%")
                    ->orWhere('v.business_name', 'ilike', "%{$search}%")
                    ->orWhere('e.location_name', 'ilike', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('e.status', $status);
        }

        if ($typeId = $request->input('type_id')) {
            $query->where('e.type_id', (int) $typeId);
        }

        if ($vendorId = $request->input('vendor_id')) {
            $query->where('e.vendor_id', (int) $vendorId);
        }

        if ($location = $request->input('location')) {
            $query->where('e.location_name', $location);
        }

        if ($request->boolean('low_rating') && Schema::hasTable('experience_user_events')) {
            $query->whereRaw(
                "(select avg(ev.rating_value)::numeric
                  from experience_user_events ev
                  where ev.experience_id = e.id
                    and ev.event_type = 'rate'
                    and ev.rating_value is not null) < 3"
            );
        }

        if ($createdFrom = $request->input('created_from')) {
            $query->whereDate('e.created_at', '>=', $createdFrom);
        }

        if ($createdTo = $request->input('created_to')) {
            $query->whereDate('e.created_at', '<=', $createdTo);
        }

        if ($vibeId = $request->input('vibe_id')) {
            if (Schema::hasTable('experience_experience_vibes')) {
                $query->whereExists(function ($sub) use ($vibeId) {
                    $sub->select(DB::raw(1))
                        ->from('experience_experience_vibes as ev')
                        ->whereColumn('ev.experience_id', 'e.id')
                        ->where('ev.vibe_id', (int) $vibeId);
                });
            }
        }

        $query->select([
            'e.id',
            'e.title',
            'e.base_price',
            'e.currency',
            'e.status',
            'e.cover_media_url',
            'e.is_featured',
            'e.location_name',
            'e.created_at',
            'e.vendor_id',
            'v.business_name as vendor_name',
            DB::raw("(select coalesce(count(*),0) from experience_bookings b where b.experience_id = e.id and b.status = 'paid' and b.paid_at >= (now() - interval '30 days')) as bookings_30d"),
            DB::raw("(select coalesce(sum(b.total),0) from experience_bookings b where b.experience_id = e.id and b.status = 'paid' and b.paid_at >= (now() - interval '30 days')) as revenue_30d"),
            DB::raw("(select coalesce(avg(ev.rating_value),0) from experience_user_events ev where ev.experience_id = e.id and ev.event_type = 'rate' and ev.rating_value is not null) as avg_rating"),
            DB::raw("case when (select count(*) from experience_bookings b where b.experience_id = e.id and b.created_at >= (now() - interval '30 days')) > 0
                    then round((select count(*) from experience_bookings b where b.experience_id = e.id and b.status in ('cancelled','refunded') and b.created_at >= (now() - interval '30 days'))::decimal
                        / (select count(*) from experience_bookings b where b.experience_id = e.id and b.created_at >= (now() - interval '30 days')) * 100, 2)
                    else 0 end as cancellation_rate"),
            DB::raw("(select count(*) from experience_bookings b where b.experience_id = e.id and b.status = 'paid' and b.paid_at >= (now() - interval '7 days')) as bookings_7d"),
            DB::raw("exists (
                select 1 from experience_slots s
                 where s.experience_id = e.id
                   and s.status = 'open'
                   and s.start_at > now()
                   and s.capacity_total > 0
                   and (s.capacity_booked::decimal / s.capacity_total) >= 0.8
            ) as almost_sold_out")
        ]);

        $rows = $query->orderByDesc('e.created_at')->limit(200)->get();

        $experiences = $rows->map(function ($row) {
            $cancellationRate = (float) $row->cancellation_rate;
            $avgRating = (float) $row->avg_rating;
            $bookings7d = (int) $row->bookings_7d;

            return [
                'id' => $row->id,
                'title' => $row->title,
                'vendor_name' => $row->vendor_name,
                'vendor_id' => (int) $row->vendor_id,
                'base_price' => (float) $row->base_price,
                'currency' => $row->currency,
                'status' => $row->status,
                'cover_media_url' => $row->cover_media_url,
                'location_name' => $row->location_name,
                'is_featured' => (bool) $row->is_featured,
                'bookings_30d' => (int) $row->bookings_30d,
                'revenue_30d' => (float) $row->revenue_30d,
                'avg_rating' => $avgRating,
                'cancellation_rate' => $cancellationRate,
                'flags' => [
                    'trending' => $bookings7d >= 5,
                    'high_cancellation' => $cancellationRate > 20,
                    'low_rating' => $avgRating > 0 && $avgRating < 3,
                    'almost_sold_out' => (bool) $row->almost_sold_out,
                ],
            ];
        });

        $vendors = DB::table('vendors')->select('id', 'business_name')->orderBy('business_name')->get();
        $locations = DB::table('experiences')->select('location_name')->distinct()->orderBy('location_name')->get()->pluck('location_name');
        $vibes = [];
        if (Schema::hasTable('experience_vibes')) {
            $vibes = DB::table('experience_vibes')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->select('id', 'name')
                ->get();
        }
        $types = [];
        if (Schema::hasTable('experience_types')) {
            $types = DB::table('experience_types')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->select('id', 'name')
                ->get();
        }

        return response()->json([
            'experiences' => $experiences,
            'filters' => [
                'vendors' => $vendors,
                'locations' => $locations,
                'vibes' => $vibes,
                'types' => $types,
            ],
        ]);
    }

    public function meta(): JsonResponse
    {
        $vendors = DB::table('vendors')->select('id', 'business_name')->orderBy('business_name')->get();
        $vibes = DB::table('experience_vibes')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->select('id', 'name')
            ->get();
        $occasions = DB::table('experience_categories')
            ->where('type', 'occasion')
            ->where('active', true)
            ->orderBy('sort_order')
            ->select('code', 'label')
            ->get();
        $curatedDays = DB::table('experience_categories')
            ->where('type', 'curated_day')
            ->where('active', true)
            ->orderBy('sort_order')
            ->select('code', 'label')
            ->get();
        $types = DB::table('experience_types')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->select('id', 'name')
            ->get();
        $policies = DB::table('cancellation_policies')
            ->where('active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'cancel_before_hours', 'refund_percent', 'voucher_instead']);

        return response()->json([
            'vendors' => $vendors,
            'types' => $types,
            'categories' => [
                'vibes' => $vibes,
                'occasions' => $occasions,
                'curated_days' => $curatedDays,
            ],
            'policies' => $policies,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $experience = DB::table('experiences')->where('id', $id)->first();
        if (!$experience) {
            return response()->json(['error' => 'Experience not found'], 404);
        }

        $paidCount = (int) DB::table('experience_bookings')
            ->where('experience_id', $id)
            ->where('status', 'paid')
            ->count();

        $vendor = DB::table('vendors')->select('id', 'business_name')->where('id', $experience->vendor_id)->first();
        $type = null;
        if (!empty($experience->type_id)) {
            $type = DB::table('experience_types')->select('id', 'name')->where('id', $experience->type_id)->first();
        }
        $tags = [];
        if (Schema::hasTable('experience_tags')) {
            $tags = DB::table('experience_tags as t')
                ->join('experience_categories as c', 'c.id', '=', 't.category_id')
                ->where('t.experience_id', $id)
                ->select('c.type', 'c.code', 'c.label')
                ->get();
        }
        $vibes = [];
        if (Schema::hasTable('experience_experience_vibes')) {
            $vibes = DB::table('experience_experience_vibes as ev')
                ->join('experience_vibes as v', 'v.id', '=', 'ev.vibe_id')
                ->where('ev.experience_id', $id)
                ->select('v.id', 'v.name')
                ->get();
        }

        $policy = DB::table('experience_policy as ep')
            ->join('cancellation_policies as cp', 'cp.id', '=', 'ep.policy_id')
            ->where('ep.experience_id', $id)
            ->select('cp.*')
            ->first();

        $slots = DB::table('experience_slots')
            ->where('experience_id', $id)
            ->orderBy('start_at')
            ->get();

        $addons = DB::table('experience_addons')
            ->where('experience_id', $id)
            ->orderBy('created_at')
            ->get();

        $performance = [
            'revenue_total' => (float) DB::table('experience_bookings')->where('experience_id', $id)->where('status', 'paid')->sum('total'),
            'paid_bookings_total' => (int) DB::table('experience_bookings')->where('experience_id', $id)->where('status', 'paid')->count(),
            'bookings_7d' => (int) DB::table('experience_bookings')->where('experience_id', $id)->where('status', 'paid')->where('paid_at', '>=', now()->subDays(7))->count(),
            'avg_rating' => (float) DB::table('experience_user_events')->where('experience_id', $id)->where('event_type', 'rate')->avg('rating_value'),
            'cancellation_rate' => 0.0,
        ];
        $totalBookings = (int) DB::table('experience_bookings')->where('experience_id', $id)->count();
        if ($totalBookings > 0) {
            $cancelled = (int) DB::table('experience_bookings')->where('experience_id', $id)->whereIn('status', ['cancelled', 'refunded'])->count();
            $performance['cancellation_rate'] = round(($cancelled / $totalBookings) * 100, 2);
        }

        $recentBookings = DB::table('experience_bookings as b')
            ->leftJoin('users as u', 'u.id', '=', 'b.user_id')
            ->where('b.experience_id', $id)
            ->orderByDesc('b.created_at')
            ->limit(10)
            ->select('b.id', 'b.booking_ref', 'b.status', 'b.total', 'b.created_at', 'u.name as user_name')
            ->get();

        return response()->json([
            'experience' => $experience,
            'vendor' => $vendor,
            'type' => $type,
            'tags' => $tags,
            'vibes' => $vibes,
            'policy' => $policy,
            'slots' => $slots,
            'addons' => $addons,
            'performance' => $performance,
            'recent_bookings' => $recentBookings,
            'booking_mode_locked' => $paidCount > 0,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'vendor_id' => ['required', 'integer', 'exists:vendors,id'],
            'type_id' => ['required', 'integer', 'exists:experience_types,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:3'],
            'location_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
            'cover_media_url' => ['nullable', 'string', 'max:2048'],
            'gallery_media_json' => ['nullable'],
            'status' => ['required', Rule::in(['draft', 'pending_approval', 'published'])],
            'booking_mode' => ['nullable', Rule::in(['slot', 'table'])],
            'can_have_cashback' => ['nullable', 'boolean'],
            'cashback_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'can_have_miles' => ['nullable', 'boolean'],
            'vibe_ids' => ['array'],
            'vibe_ids.*' => ['integer', 'exists:experience_vibes,id'],
            'occasion_codes' => ['array'],
            'occasion_codes.*' => ['string'],
            'curated_day_codes' => ['array'],
            'curated_day_codes.*' => ['string'],
            'policy_id' => ['nullable', 'integer', 'exists:cancellation_policies,id'],
        ]);

        if (array_key_exists('gallery_media_json', $data) && is_array($data['gallery_media_json'])) {
            $data['gallery_media_json'] = json_encode($data['gallery_media_json']);
        }

        $id = DB::table('experiences')->insertGetId([
            'vendor_id' => $data['vendor_id'],
            'type_id' => $data['type_id'],
            'title' => $data['title'],
            'description' => $data['description'],
            'base_price' => $data['base_price'],
            'currency' => $data['currency'],
            'location_name' => $data['location_name'],
            'address' => $data['address'],
            'lat' => $data['lat'] ?? null,
            'lng' => $data['lng'] ?? null,
            'cover_media_url' => $data['cover_media_url'] ?? null,
            'gallery_media_json' => $data['gallery_media_json'] ?? null,
            'status' => $data['status'],
            'booking_mode' => $data['booking_mode'] ?? 'slot',
            'can_have_cashback' => (bool) ($data['can_have_cashback'] ?? false),
            'cashback_percentage' => $data['cashback_percentage'] ?? null,
            'can_have_miles' => (bool) ($data['can_have_miles'] ?? false),
            'is_featured' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $tagIds = [];
        $tagIds = array_merge($tagIds, $this->resolveCategoryIds($data['occasion_codes'] ?? [], 'occasion'));
        $tagIds = array_merge($tagIds, $this->resolveCategoryIds($data['curated_day_codes'] ?? [], 'curated_day'));
        $this->syncTags($id, $tagIds);
        $this->syncVibes($id, $data['vibe_ids'] ?? []);

        if (!empty($data['policy_id'])) {
            DB::table('experience_policy')->updateOrInsert(
                ['experience_id' => $id],
                ['policy_id' => $data['policy_id'], 'created_at' => now()]
            );
        }

        return response()->json(['id' => $id], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'vendor_id' => ['required', 'integer', 'exists:vendors,id'],
            'type_id' => ['required', 'integer', 'exists:experience_types,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:3'],
            'location_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
            'cover_media_url' => ['nullable', 'string', 'max:2048'],
            'gallery_media_json' => ['nullable'],
            'status' => ['required', Rule::in(['draft', 'pending_approval', 'published', 'paused', 'rejected', 'archived'])],
            'booking_mode' => ['nullable', Rule::in(['slot', 'table'])],
            'can_have_cashback' => ['nullable', 'boolean'],
            'cashback_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'can_have_miles' => ['nullable', 'boolean'],
            'vibe_ids' => ['array'],
            'vibe_ids.*' => ['integer', 'exists:experience_vibes,id'],
            'occasion_codes' => ['array'],
            'occasion_codes.*' => ['string'],
            'curated_day_codes' => ['array'],
            'curated_day_codes.*' => ['string'],
            'policy_id' => ['nullable', 'integer', 'exists:cancellation_policies,id'],
        ]);

        $paidCount = DB::table('experience_bookings')->where('experience_id', $id)->where('status', 'paid')->count();
        if ($paidCount > 0 && array_key_exists('booking_mode', $data)) {
            $currentMode = DB::table('experiences')->where('id', $id)->value('booking_mode') ?: 'slot';
            if ($data['booking_mode'] !== $currentMode) {
                return response()->json(['error' => 'Booking mode is locked once paid bookings exist.'], 400);
            }
        }

        if (array_key_exists('gallery_media_json', $data) && is_array($data['gallery_media_json'])) {
            $data['gallery_media_json'] = json_encode($data['gallery_media_json']);
        }

        DB::table('experiences')->where('id', $id)->update([
            'vendor_id' => $data['vendor_id'],
            'type_id' => $data['type_id'],
            'title' => $data['title'],
            'description' => $data['description'],
            'base_price' => $data['base_price'],
            'currency' => $data['currency'],
            'location_name' => $data['location_name'],
            'address' => $data['address'],
            'lat' => $data['lat'] ?? null,
            'lng' => $data['lng'] ?? null,
            'cover_media_url' => $data['cover_media_url'] ?? null,
            'gallery_media_json' => $data['gallery_media_json'] ?? null,
            'status' => $data['status'],
            'booking_mode' => $data['booking_mode'] ?? DB::raw('booking_mode'),
            'can_have_cashback' => (bool) ($data['can_have_cashback'] ?? false),
            'cashback_percentage' => $data['cashback_percentage'] ?? null,
            'can_have_miles' => (bool) ($data['can_have_miles'] ?? false),
            'updated_at' => now(),
        ]);

        $tagIds = [];
        $tagIds = array_merge($tagIds, $this->resolveCategoryIds($data['occasion_codes'] ?? [], 'occasion'));
        $tagIds = array_merge($tagIds, $this->resolveCategoryIds($data['curated_day_codes'] ?? [], 'curated_day'));
        $this->syncTags($id, $tagIds);
        $this->syncVibes($id, $data['vibe_ids'] ?? []);

        if (!empty($data['policy_id'])) {
            DB::table('experience_policy')->updateOrInsert(
                ['experience_id' => $id],
                ['policy_id' => $data['policy_id'], 'created_at' => now()]
            );
        } else {
            DB::table('experience_policy')->where('experience_id', $id)->delete();
        }

        return response()->json(['success' => true]);
    }

    public function archive(int $id): JsonResponse
    {
        DB::table('experiences')->where('id', $id)->update([
            'status' => 'archived',
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function destroy(int $id): JsonResponse
    {
        $paidCount = DB::table('experience_bookings')->where('experience_id', $id)->where('status', 'paid')->count();
        $experience = DB::table('experiences')->where('id', $id)->first();
        if (!$experience) {
            return response()->json(['error' => 'Experience not found'], 404);
        }
        if ($paidCount > 0 || $experience->status !== 'draft') {
            return response()->json(['error' => 'Only draft experiences with no paid bookings can be deleted'], 400);
        }

        DB::table('experiences')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    public function storeSlot(Request $request, int $experienceId): JsonResponse
    {
        $data = $request->validate([
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date'],
            'capacity_total' => ['required', 'integer', 'min:1'],
            'price_override' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['open', 'closed'])],
        ]);

        $id = DB::table('experience_slots')->insertGetId([
            'experience_id' => $experienceId,
            'start_at' => $data['start_at'],
            'end_at' => $data['end_at'],
            'capacity_total' => $data['capacity_total'],
            'capacity_booked' => 0,
            'price_override' => $data['price_override'] ?? null,
            'status' => $data['status'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['id' => $id], 201);
    }

    public function availableTables(Request $request, int $experienceId): JsonResponse
    {
        $data = $request->validate([
            'slot_id' => ['required', 'integer', 'exists:experience_slots,id'],
            'guests_count' => ['required', 'integer', 'min:1'],
        ]);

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

    public function updateSlot(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date'],
            'capacity_total' => ['required', 'integer', 'min:1'],
            'capacity_booked' => ['required', 'integer', 'min:0'],
            'price_override' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['open', 'closed'])],
        ]);

        DB::table('experience_slots')->where('id', $id)->update([
            'start_at' => $data['start_at'],
            'end_at' => $data['end_at'],
            'capacity_total' => $data['capacity_total'],
            'capacity_booked' => $data['capacity_booked'],
            'price_override' => $data['price_override'] ?? null,
            'status' => $data['status'],
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function deleteSlot(int $id): JsonResponse
    {
        DB::table('experience_slots')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    public function storeAddon(Request $request, int $experienceId): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string', 'max:2048'],
            'price' => ['required', 'numeric', 'min:0'],
            'max_qty' => ['nullable', 'integer', 'min:1'],
            'active' => ['required', 'boolean'],
        ]);

        $id = DB::table('experience_addons')->insertGetId([
            'experience_id' => $experienceId,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'image_url' => $data['image_url'] ?? null,
            'price' => $data['price'],
            'max_qty' => $data['max_qty'] ?? null,
            'active' => $data['active'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['id' => $id], 201);
    }

    public function updateAddon(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string', 'max:2048'],
            'price' => ['required', 'numeric', 'min:0'],
            'max_qty' => ['nullable', 'integer', 'min:1'],
            'active' => ['required', 'boolean'],
        ]);

        DB::table('experience_addons')->where('id', $id)->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'image_url' => $data['image_url'] ?? null,
            'price' => $data['price'],
            'max_qty' => $data['max_qty'] ?? null,
            'active' => $data['active'],
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function deleteAddon(int $id): JsonResponse
    {
        DB::table('experience_addons')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    public function addonLibrary(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));

        $addons = DB::table('experience_addons')
            ->select('name', 'price', 'max_qty')
            ->when($query !== '', function ($q) use ($query) {
                $q->where('name', 'ilike', '%' . $query . '%');
            })
            ->distinct()
            ->orderBy('name')
            ->limit(50)
            ->get();

        return response()->json(['addons' => $addons]);
    }

    public function updatePolicy(Request $request, int $experienceId): JsonResponse
    {
        $data = $request->validate([
            'policy_id' => ['nullable', 'integer', 'exists:cancellation_policies,id'],
        ]);

        if (!empty($data['policy_id'])) {
            DB::table('experience_policy')->updateOrInsert(
                ['experience_id' => $experienceId],
                ['policy_id' => $data['policy_id'], 'created_at' => now()]
            );
        } else {
            DB::table('experience_policy')->where('experience_id', $experienceId)->delete();
        }

        return response()->json(['success' => true]);
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', 'string', Rule::in(['draft', 'pending_approval', 'published', 'paused', 'rejected', 'archived'])],
            'rejection_reason' => ['nullable', 'string'],
        ]);

        DB::table('experiences')->where('id', $id)->update([
            'status' => $data['status'],
            'rejection_reason' => $data['status'] === 'rejected' ? ($data['rejection_reason'] ?? null) : null,
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function toggleFeature(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'is_featured' => ['required', 'boolean'],
        ]);

        DB::table('experiences')->where('id', $id)->update([
            'is_featured' => $data['is_featured'],
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function approve(int $id): JsonResponse
    {
        DB::table('experiences')->where('id', $id)->update([
            'status' => 'published',
            'rejection_reason' => null,
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function reject(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'reason' => ['nullable', 'string'],
        ]);

        DB::table('experiences')->where('id', $id)->update([
            'status' => 'rejected',
            'rejection_reason' => $data['reason'] ?? null,
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function pending(): JsonResponse
    {
        $rows = DB::table('experiences as e')
            ->leftJoin('vendors as v', 'v.id', '=', 'e.vendor_id')
            ->where('e.status', 'pending_approval')
            ->orderByDesc('e.created_at')
            ->select([
                'e.id',
                'e.title',
                'e.cover_media_url',
                'e.created_at',
                'v.business_name as vendor_name',
                DB::raw("exists (select 1 from experience_policy ep where ep.experience_id = e.id) as has_policy"),
            ])
            ->get();

        $tags = [];
        if (Schema::hasTable('experience_tags')) {
            $tagRows = DB::table('experience_tags as t')
                ->join('experience_categories as c', 'c.id', '=', 't.category_id')
                ->whereIn('t.experience_id', $rows->pluck('id'))
                ->select('t.experience_id', 'c.type', 'c.code', 'c.label')
                ->get();
            foreach ($tagRows as $row) {
                $tags[$row->experience_id][] = [
                    'type' => $row->type,
                    'code' => $row->code,
                    'label' => $row->label,
                ];
            }
        }

        $payload = $rows->map(function ($row) use ($tags) {
            return [
                'id' => $row->id,
                'title' => $row->title,
                'cover_media_url' => $row->cover_media_url,
                'created_at' => $row->created_at,
                'vendor_name' => $row->vendor_name,
                'tags' => $tags[$row->id] ?? [],
                'has_policy' => (bool) $row->has_policy,
            ];
        });

        return response()->json(['items' => $payload]);
    }

    public function categories(): JsonResponse
    {
        $rows = DB::table('experience_categories')
            ->whereIn('type', ['occasion', 'curated_day'])
            ->orderBy('type')
            ->orderBy('sort_order')
            ->orderBy('label')
            ->get();

        return response()->json(['categories' => $rows]);
    }

    public function storeCategory(Request $request): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', 'string', Rule::in(['occasion', 'curated_day'])],
            'code' => ['required', 'string', 'max:100'],
            'label' => ['required', 'string', 'max:255'],
            'active' => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $exists = DB::table('experience_categories')->where('code', $data['code'])->exists();
        if ($exists) {
            return response()->json(['error' => 'Code already exists'], 422);
        }

        $id = DB::table('experience_categories')->insertGetId([
            'type' => $data['type'],
            'code' => $data['code'],
            'label' => $data['label'],
            'active' => $data['active'],
            'sort_order' => $data['sort_order'] ?? 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['id' => $id], 201);
    }

    public function updateCategory(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', 'string', Rule::in(['occasion', 'curated_day'])],
            'code' => ['required', 'string', 'max:100'],
            'label' => ['required', 'string', 'max:255'],
            'active' => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $exists = DB::table('experience_categories')
            ->where('code', $data['code'])
            ->where('id', '<>', $id)
            ->exists();
        if ($exists) {
            return response()->json(['error' => 'Code already exists'], 422);
        }

        DB::table('experience_categories')->where('id', $id)->update([
            'type' => $data['type'],
            'code' => $data['code'],
            'label' => $data['label'],
            'active' => $data['active'],
            'sort_order' => $data['sort_order'] ?? 0,
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function deleteCategory(int $id): JsonResponse
    {
        $inUse = DB::table('experience_tags')->where('category_id', $id)->exists();
        if ($inUse) {
            return response()->json(['error' => 'Category in use'], 400);
        }

        DB::table('experience_categories')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    public function slots(Request $request): JsonResponse
    {
        $query = DB::table('experience_slots as s')
            ->join('experiences as e', 'e.id', '=', 's.experience_id');

        if ($experienceId = $request->input('experience_id')) {
            $query->where('s.experience_id', (int) $experienceId);
        }
        if ($status = $request->input('status')) {
            $query->where('s.status', $status);
        }
        if ($from = $request->input('from')) {
            $query->where('s.start_at', '>=', $from);
        }
        if ($to = $request->input('to')) {
            $query->where('s.start_at', '<=', $to);
        }

        $slots = $query
            ->orderBy('s.start_at')
            ->select([
                's.id',
                's.experience_id',
                'e.title as experience_title',
                's.start_at',
                's.end_at',
                's.capacity_total',
                's.capacity_booked',
                's.price_override',
                's.status',
            ])
            ->limit(300)
            ->get();

        $experiences = DB::table('experiences')
            ->select('id', 'title')
            ->orderBy('title')
            ->get();

        return response()->json([
            'slots' => $slots,
            'experiences' => $experiences,
        ]);
    }

    public function addons(Request $request): JsonResponse
    {
        $query = DB::table('experience_addons as a')
            ->join('experiences as e', 'e.id', '=', 'a.experience_id');

        if ($experienceId = $request->input('experience_id')) {
            $query->where('a.experience_id', (int) $experienceId);
        }
        if ($active = $request->input('active')) {
            $query->where('a.active', filter_var($active, FILTER_VALIDATE_BOOLEAN));
        }

        $addons = $query
            ->orderBy('a.created_at', 'desc')
            ->select([
                'a.id',
                'a.experience_id',
                'e.title as experience_title',
                'a.name',
                'a.description',
                'a.image_url',
                'a.price',
                'a.max_qty',
                'a.active',
            ])
            ->limit(300)
            ->get();

        $experiences = DB::table('experiences')
            ->select('id', 'title')
            ->orderBy('title')
            ->get();

        return response()->json([
            'addons' => $addons,
            'experiences' => $experiences,
        ]);
    }

    public function policies(): JsonResponse
    {
        $policies = DB::table('cancellation_policies')->orderBy('name')->get();
        return response()->json(['policies' => $policies]);
    }

    public function storePolicy(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'cancel_before_hours' => ['required', 'integer', 'min:0'],
            'refund_percent' => ['required', 'integer', 'min:0', 'max:100'],
            'voucher_instead' => ['required', 'boolean'],
            'voucher_validity_days' => ['nullable', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
            'active' => ['required', 'boolean'],
        ]);

        $id = DB::table('cancellation_policies')->insertGetId([
            'name' => $data['name'],
            'cancel_before_hours' => $data['cancel_before_hours'],
            'refund_percent' => $data['refund_percent'],
            'voucher_instead' => $data['voucher_instead'],
            'voucher_validity_days' => $data['voucher_validity_days'] ?? null,
            'notes' => $data['notes'] ?? null,
            'active' => $data['active'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['id' => $id], 201);
    }

    public function updatePolicyRecord(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'cancel_before_hours' => ['required', 'integer', 'min:0'],
            'refund_percent' => ['required', 'integer', 'min:0', 'max:100'],
            'voucher_instead' => ['required', 'boolean'],
            'voucher_validity_days' => ['nullable', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
            'active' => ['required', 'boolean'],
        ]);

        DB::table('cancellation_policies')->where('id', $id)->update([
            'name' => $data['name'],
            'cancel_before_hours' => $data['cancel_before_hours'],
            'refund_percent' => $data['refund_percent'],
            'voucher_instead' => $data['voucher_instead'],
            'voucher_validity_days' => $data['voucher_validity_days'] ?? null,
            'notes' => $data['notes'] ?? null,
            'active' => $data['active'],
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function deletePolicyRecord(int $id): JsonResponse
    {
        $inUse = DB::table('experience_policy')->where('policy_id', $id)->exists();
        if ($inUse) {
            return response()->json(['error' => 'Policy in use'], 400);
        }

        DB::table('cancellation_policies')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    public function bookings(Request $request): JsonResponse
    {
        $query = DB::table('experience_bookings as b')
            ->leftJoin('experiences as e', 'e.id', '=', 'b.experience_id')
            ->leftJoin('vendors as v', 'v.id', '=', 'b.vendor_id')
            ->leftJoin('users as u', 'u.id', '=', 'b.user_id');

        if ($status = $request->input('status')) {
            $query->where('b.status', $status);
        }
        if ($experienceId = $request->input('experience_id')) {
            $query->where('b.experience_id', (int) $experienceId);
        }
        if ($vendorId = $request->input('vendor_id')) {
            $query->where('b.vendor_id', (int) $vendorId);
        }
        if ($from = $request->input('from')) {
            $query->whereDate('b.created_at', '>=', $from);
        }
        if ($to = $request->input('to')) {
            $query->whereDate('b.created_at', '<=', $to);
        }

        $bookings = $query
            ->orderByDesc('b.created_at')
            ->select([
                'b.id',
                'b.booking_ref',
                'b.status',
                'b.total',
                'b.guests_count',
                'b.created_at',
                'b.paid_at',
                'e.title as experience_title',
                'v.business_name as vendor_name',
                'u.name as user_name',
            ])
            ->limit(300)
            ->get();

        $experiences = DB::table('experiences')->select('id', 'title')->orderBy('title')->get();
        $vendors = DB::table('vendors')->select('id', 'business_name')->orderBy('business_name')->get();

        return response()->json([
            'bookings' => $bookings,
            'experiences' => $experiences,
            'vendors' => $vendors,
        ]);
    }

    public function bookingDetail(int $id): JsonResponse
    {
        $booking = DB::table('experience_bookings as b')
            ->leftJoin('experiences as e', 'e.id', '=', 'b.experience_id')
            ->leftJoin('vendors as v', 'v.id', '=', 'b.vendor_id')
            ->leftJoin('users as u', 'u.id', '=', 'b.user_id')
            ->leftJoin('experience_slots as s', 's.id', '=', 'b.slot_id')
            ->select([
                'b.*',
                'e.title as experience_title',
                'e.booking_mode as experience_booking_mode',
                'v.business_name as vendor_name',
                'u.name as user_name',
                'u.email as user_email',
                'u.phone as user_phone',
                's.start_at as slot_start_at',
                's.end_at as slot_end_at',
                's.status as slot_status',
            ])
            ->where('b.id', $id)
            ->first();

        if (!$booking) {
            return response()->json(['error' => 'Booking not found'], 404);
        }

        $addons = DB::table('experience_booking_addons as ba')
            ->leftJoin('experience_addons as a', 'a.id', '=', 'ba.addon_id')
            ->where('ba.booking_id', $id)
            ->select([
                'ba.id',
                'ba.qty',
                'ba.unit_price',
                'ba.line_total',
                'a.name as addon_name',
            ])
            ->get();

        $payment = DB::table('experience_payments')
            ->where('booking_id', $id)
            ->orderByDesc('created_at')
            ->first();

        $ticket = DB::table('experience_tickets as t')
            ->leftJoin('users as u', 'u.id', '=', 't.validated_by_vendor_user_id')
            ->where('t.booking_id', $id)
            ->select([
                't.*',
                'u.name as validated_by_name',
            ])
            ->first();

        $table = DB::table('experience_booking_tables as bt')
            ->leftJoin('experience_venue_tables as vt', 'vt.id', '=', 'bt.table_id')
            ->leftJoin('experience_venues as ve', 've.id', '=', 'vt.venue_id')
            ->where('bt.booking_id', $id)
            ->select([
                'bt.id',
                'bt.table_id',
                'bt.slot_id',
                'bt.guests_count',
                'bt.status',
                'vt.table_code',
                'vt.name as table_name',
                'vt.zone',
                've.name as venue_name',
            ])
            ->first();

        $slotHold = DB::table('experience_slot_holds')
            ->where('booking_id', $id)
            ->orderByDesc('created_at')
            ->first();

        $tableHold = DB::table('experience_table_holds')
            ->where('booking_id', $id)
            ->orderByDesc('created_at')
            ->first();

        return response()->json([
            'booking' => $booking,
            'addons' => $addons,
            'payment' => $payment,
            'ticket' => $ticket,
            'table' => $table,
            'slot_hold' => $slotHold,
            'table_hold' => $tableHold,
        ]);
    }

    public function markBookingPaid(Request $request, int $id): JsonResponse
    {
        $booking = DB::table('experience_bookings')->where('id', $id)->first();
        if (!$booking) {
            return response()->json(['error' => 'Booking not found'], 404);
        }
        if ($booking->status === 'paid') {
            return response()->json(['error' => 'Booking already paid'], 400);
        }

        $service = app(ExperiencePaymentService::class);
        $result = $service->completeBookingPayment($booking->id, [
            'provider' => 'wallet',
            'provider_reference' => 'ADMIN-MARK-' . $booking->id . '-' . Str::upper(Str::random(6)),
            'amount' => $booking->total,
            'currency' => $booking->currency ?? 'RWF',
            'status' => 'success',
            'status_reason' => 'admin_mark_paid',
            'admin_user_id' => $request->user()?->id,
        ]);

        return response()->json([
            'success' => true,
            'result' => $result,
        ]);
    }

    public function bookingPdf(int $id)
    {
        $booking = DB::table('experience_bookings as b')
            ->leftJoin('experiences as e', 'e.id', '=', 'b.experience_id')
            ->leftJoin('vendors as v', 'v.id', '=', 'b.vendor_id')
            ->leftJoin('users as u', 'u.id', '=', 'b.user_id')
            ->leftJoin('experience_slots as s', 's.id', '=', 'b.slot_id')
            ->select([
                'b.*',
                'e.title as experience_title',
                'e.booking_mode as experience_booking_mode',
                'v.business_name as vendor_name',
                'u.name as user_name',
                'u.email as user_email',
                'u.phone as user_phone',
                's.start_at as slot_start_at',
                's.end_at as slot_end_at',
            ])
            ->where('b.id', $id)
            ->first();

        if (!$booking) {
            abort(404, 'Booking not found');
        }

        $addons = DB::table('experience_booking_addons as ba')
            ->leftJoin('experience_addons as a', 'a.id', '=', 'ba.addon_id')
            ->where('ba.booking_id', $id)
            ->select([
                'ba.qty',
                'ba.unit_price',
                'ba.line_total',
                'a.name as addon_name',
            ])
            ->get();

        $payment = DB::table('experience_payments')
            ->where('booking_id', $id)
            ->orderByDesc('created_at')
            ->first();

        $ticket = DB::table('experience_tickets')
            ->where('booking_id', $id)
            ->first();

        $table = DB::table('experience_booking_tables as bt')
            ->leftJoin('experience_venue_tables as vt', 'vt.id', '=', 'bt.table_id')
            ->leftJoin('experience_venues as ve', 've.id', '=', 'vt.venue_id')
            ->where('bt.booking_id', $id)
            ->select([
                'bt.guests_count',
                'bt.status',
                'vt.table_code',
                'vt.name as table_name',
                'vt.zone',
                've.name as venue_name',
            ])
            ->first();

        $siteName = Setting::get('site_name', 'Toonga');
        $siteEmail = Setting::get('site_email');
        $sitePhone = Setting::get('site_phone');
        $siteAddress = Setting::get('site_address');
        $logoData = $this->resolveLogoData();

        $pdf = Pdf::loadView('admin.experience.booking-pdf', [
            'booking' => $booking,
            'addons' => $addons,
            'payment' => $payment,
            'ticket' => $ticket,
            'table' => $table,
            'siteName' => $siteName,
            'siteEmail' => $siteEmail,
            'sitePhone' => $sitePhone,
            'siteAddress' => $siteAddress,
            'logoData' => $logoData,
        ])->setPaper('A4', 'portrait');

        $safeRef = preg_replace('/[^A-Za-z0-9_-]/', '_', $booking->booking_ref);
        return $pdf->download("experience-booking-{$safeRef}.pdf");
    }

    private function resolveLogoData(): ?string
    {
        $paths = [];
        try {
            $logoSetting = Setting::get('site_logo');
            if (!empty($logoSetting) && !str_starts_with($logoSetting, 'http')) {
                $paths[] = Storage::disk('public')->path(ltrim($logoSetting, '/'));
            }
        } catch (\Throwable $e) {
            // ignore
        }

        $paths[] = public_path('image/logo.png');
        $paths[] = public_path('images/logo.png');
        $paths[] = public_path('logo.png');

        foreach ($paths as $path) {
            if ($path && is_file($path)) {
                $content = @file_get_contents($path);
                if ($content === false) {
                    continue;
                }
                $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                $mime = match ($extension) {
                    'svg' => 'image/svg+xml',
                    'jpg', 'jpeg' => 'image/jpeg',
                    'png' => 'image/png',
                    default => null,
                };
                if (!$mime) {
                    continue;
                }

                return 'data:' . $mime . ';base64,' . base64_encode($content);
            }
        }

        return null;
    }

    public function tickets(Request $request): JsonResponse
    {
        $query = DB::table('experience_tickets as t')
            ->join('experience_bookings as b', 'b.id', '=', 't.booking_id')
            ->join('experiences as e', 'e.id', '=', 'b.experience_id')
            ->join('vendors as v', 'v.id', '=', 'b.vendor_id')
            ->leftJoin('experience_booking_tables as bt', 'bt.booking_id', '=', 'b.id')
            ->leftJoin('experience_venue_tables as vt', 'vt.id', '=', 'bt.table_id')
            ->leftJoin('users as u', 'u.id', '=', 't.validated_by_vendor_user_id');

        if ($status = $request->input('status')) {
            $query->where('t.status', $status);
        }
        if ($experienceId = $request->input('experience_id')) {
            $query->where('b.experience_id', (int) $experienceId);
        }
        if ($vendorId = $request->input('vendor_id')) {
            $query->where('b.vendor_id', (int) $vendorId);
        }

        $tickets = $query
            ->orderByDesc('t.created_at')
            ->select([
                't.id',
                't.qr_token',
                't.status',
                't.validated_at',
                'b.booking_ref',
                'b.guests_count',
                'e.title as experience_title',
                'v.business_name as vendor_name',
                'vt.table_code',
                'u.name as validated_by',
            ])
            ->limit(300)
            ->get();

        $experiences = DB::table('experiences')->select('id', 'title')->orderBy('title')->get();
        $vendors = DB::table('vendors')->select('id', 'business_name')->orderBy('business_name')->get();

        return response()->json([
            'tickets' => $tickets,
            'experiences' => $experiences,
            'vendors' => $vendors,
        ]);
    }

    public function preferenceQuestions(): JsonResponse
    {
        $questions = DB::table('experience_preference_questions')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        return response()->json(['questions' => $questions]);
    }

    public function storePreferenceQuestion(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'question_type' => ['required', 'string'],
            'is_required' => ['required', 'boolean'],
            'active' => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
            'min_value' => ['nullable', 'numeric'],
            'max_value' => ['nullable', 'numeric'],
            'step_value' => ['nullable', 'numeric'],
            'ui_hint' => ['nullable', 'string', 'max:50'],
        ]);

        $exists = DB::table('experience_preference_questions')->where('code', $data['code'])->exists();
        if ($exists) {
            return response()->json(['error' => 'Code already exists'], 422);
        }

        $id = DB::table('experience_preference_questions')->insertGetId([
            'code' => $data['code'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'question_type' => $data['question_type'],
            'is_required' => $data['is_required'],
            'active' => $data['active'],
            'sort_order' => $data['sort_order'] ?? 0,
            'min_value' => $data['min_value'] ?? null,
            'max_value' => $data['max_value'] ?? null,
            'step_value' => $data['step_value'] ?? null,
            'ui_hint' => $data['ui_hint'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['id' => $id], 201);
    }

    public function updatePreferenceQuestion(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'question_type' => ['required', 'string'],
            'is_required' => ['required', 'boolean'],
            'active' => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
            'min_value' => ['nullable', 'numeric'],
            'max_value' => ['nullable', 'numeric'],
            'step_value' => ['nullable', 'numeric'],
            'ui_hint' => ['nullable', 'string', 'max:50'],
        ]);

        $exists = DB::table('experience_preference_questions')
            ->where('code', $data['code'])
            ->where('id', '<>', $id)
            ->exists();
        if ($exists) {
            return response()->json(['error' => 'Code already exists'], 422);
        }

        DB::table('experience_preference_questions')->where('id', $id)->update([
            'code' => $data['code'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'question_type' => $data['question_type'],
            'is_required' => $data['is_required'],
            'active' => $data['active'],
            'sort_order' => $data['sort_order'] ?? 0,
            'min_value' => $data['min_value'] ?? null,
            'max_value' => $data['max_value'] ?? null,
            'step_value' => $data['step_value'] ?? null,
            'ui_hint' => $data['ui_hint'] ?? null,
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function deletePreferenceQuestion(int $id): JsonResponse
    {
        $inUse = DB::table('experience_preference_options')->where('question_id', $id)->exists();
        if ($inUse) {
            return response()->json(['error' => 'Question has options'], 400);
        }
        DB::table('experience_user_preference_answers')->where('question_id', $id)->delete();
        DB::table('experience_preference_questions')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    public function preferenceOptions(Request $request): JsonResponse
    {
        $query = DB::table('experience_preference_options as o')
            ->join('experience_preference_questions as q', 'q.id', '=', 'o.question_id');

        if ($questionId = $request->input('question_id')) {
            $query->where('o.question_id', (int) $questionId);
        }

        $options = $query
            ->orderBy('q.sort_order')
            ->orderBy('o.sort_order')
            ->select([
                'o.id',
                'o.question_id',
                'q.title as question_title',
                'o.code',
                'o.label',
                'o.active',
                'o.sort_order',
                'o.value_json',
                'o.weight',
            ])
            ->get();

        $questions = DB::table('experience_preference_questions')
            ->orderBy('sort_order')
            ->select('id', 'title')
            ->get();

        return response()->json([
            'options' => $options,
            'questions' => $questions,
        ]);
    }

    public function storePreferenceOption(Request $request): JsonResponse
    {
        $data = $request->validate([
            'question_id' => ['required', 'integer', 'exists:experience_preference_questions,id'],
            'code' => ['required', 'string', 'max:100'],
            'label' => ['required', 'string', 'max:255'],
            'active' => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
            'value_json' => ['nullable'],
            'weight' => ['nullable', 'numeric'],
        ]);

        $exists = DB::table('experience_preference_options')
            ->where('question_id', $data['question_id'])
            ->where('code', $data['code'])
            ->exists();
        if ($exists) {
            return response()->json(['error' => 'Option code already exists for this question'], 422);
        }

        $id = DB::table('experience_preference_options')->insertGetId([
            'question_id' => $data['question_id'],
            'code' => $data['code'],
            'label' => $data['label'],
            'active' => $data['active'],
            'sort_order' => $data['sort_order'] ?? 0,
            'value_json' => $data['value_json'] ?? [],
            'weight' => $data['weight'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['id' => $id], 201);
    }

    public function updatePreferenceOption(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'question_id' => ['required', 'integer', 'exists:experience_preference_questions,id'],
            'code' => ['required', 'string', 'max:100'],
            'label' => ['required', 'string', 'max:255'],
            'active' => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
            'value_json' => ['nullable'],
            'weight' => ['nullable', 'numeric'],
        ]);

        $exists = DB::table('experience_preference_options')
            ->where('question_id', $data['question_id'])
            ->where('code', $data['code'])
            ->where('id', '<>', $id)
            ->exists();
        if ($exists) {
            return response()->json(['error' => 'Option code already exists for this question'], 422);
        }

        DB::table('experience_preference_options')->where('id', $id)->update([
            'question_id' => $data['question_id'],
            'code' => $data['code'],
            'label' => $data['label'],
            'active' => $data['active'],
            'sort_order' => $data['sort_order'] ?? 0,
            'value_json' => $data['value_json'] ?? [],
            'weight' => $data['weight'] ?? null,
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function deletePreferenceOption(int $id): JsonResponse
    {
        $inUse = DB::table('experience_user_preference_answers')->where('option_id', $id)->exists();
        if ($inUse) {
            return response()->json(['error' => 'Option in use'], 400);
        }
        DB::table('experience_preference_options')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    public function preferenceAnswers(Request $request): JsonResponse
    {
        $query = DB::table('experience_user_preference_answers as a')
            ->join('users as u', 'u.id', '=', 'a.user_id')
            ->join('experience_preference_questions as q', 'q.id', '=', 'a.question_id')
            ->leftJoin('experience_preference_options as o', 'o.id', '=', 'a.option_id');

        if ($questionId = $request->input('question_id')) {
            $query->where('a.question_id', (int) $questionId);
        }
        if ($userId = $request->input('user_id')) {
            $query->where('a.user_id', (int) $userId);
        }

        $answers = $query
            ->orderByDesc('a.created_at')
            ->select([
                'a.id',
                'u.name as user_name',
                'u.email as user_email',
                'q.title as question_title',
                'o.label as option_label',
                'a.free_text',
                'a.numeric_value',
                'a.created_at',
            ])
            ->limit(300)
            ->get();

        $questions = DB::table('experience_preference_questions')->orderBy('sort_order')->select('id', 'title')->get();

        $completion = [
            'total_users' => (int) DB::table('users')->count(),
            'completed' => (int) DB::table('experience_user_preference_status')->where('is_completed', true)->count(),
        ];
        $completion['completion_rate'] = $completion['total_users'] > 0
            ? round(($completion['completed'] / $completion['total_users']) * 100, 2)
            : 0;

        return response()->json([
            'answers' => $answers,
            'questions' => $questions,
            'completion' => $completion,
        ]);
    }

    public function types(): JsonResponse
    {
        $types = DB::table('experience_types')->orderBy('sort_order')->orderBy('name')->get();
        return response()->json(['types' => $types]);
    }

    public function storeType(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['required', 'boolean'],
        ]);

        $exists = DB::table('experience_types')->where('code', $data['code'])->exists();
        if ($exists) {
            return response()->json(['error' => 'Code already exists'], 422);
        }

        $id = DB::table('experience_types')->insertGetId([
            'code' => $data['code'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'icon' => $data['icon'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $data['is_active'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['id' => $id], 201);
    }

    public function updateType(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['required', 'boolean'],
        ]);

        $exists = DB::table('experience_types')
            ->where('code', $data['code'])
            ->where('id', '<>', $id)
            ->exists();
        if ($exists) {
            return response()->json(['error' => 'Code already exists'], 422);
        }

        DB::table('experience_types')->where('id', $id)->update([
            'code' => $data['code'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'icon' => $data['icon'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $data['is_active'],
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function deleteType(int $id): JsonResponse
    {
        $inUse = DB::table('experiences')->where('type_id', $id)->exists();
        if ($inUse) {
            return response()->json(['error' => 'Type in use'], 400);
        }

        DB::table('experience_types')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    public function vibes(): JsonResponse
    {
        $vibes = DB::table('experience_vibes')->orderBy('sort_order')->orderBy('name')->get();
        return response()->json(['vibes' => $vibes]);
    }

    public function storeVibe(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:255'],
            'cover_image' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['required', 'boolean'],
        ]);

        $exists = DB::table('experience_vibes')->where('code', $data['code'])->exists();
        if ($exists) {
            return response()->json(['error' => 'Code already exists'], 422);
        }

        $id = DB::table('experience_vibes')->insertGetId([
            'code' => $data['code'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'icon' => $data['icon'] ?? null,
            'cover_image' => $data['cover_image'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $data['is_active'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['id' => $id], 201);
    }

    public function updateVibe(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:255'],
            'cover_image' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['required', 'boolean'],
        ]);

        $exists = DB::table('experience_vibes')
            ->where('code', $data['code'])
            ->where('id', '<>', $id)
            ->exists();
        if ($exists) {
            return response()->json(['error' => 'Code already exists'], 422);
        }

        DB::table('experience_vibes')->where('id', $id)->update([
            'code' => $data['code'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'icon' => $data['icon'] ?? null,
            'cover_image' => $data['cover_image'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $data['is_active'],
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function deleteVibe(int $id): JsonResponse
    {
        $inUse = DB::table('experience_experience_vibes')->where('vibe_id', $id)->exists();
        if ($inUse) {
            return response()->json(['error' => 'Vibe in use'], 400);
        }

        DB::table('experience_vibes')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }
}
