<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class VendorExperienceController extends Controller
{
    public function dashboard(Request $request): JsonResponse
    {
        $vendorId = (int) $request->attributes->get('vendor_id');
        $since = now()->subDays(30);

        $statusCounts = DB::table('experiences')
            ->where('vendor_id', $vendorId)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $bookings30d = DB::table('experience_bookings')
            ->where('vendor_id', $vendorId)
            ->where('created_at', '>=', $since)
            ->count();

        $revenue30d = DB::table('experience_bookings')
            ->where('vendor_id', $vendorId)
            ->where('created_at', '>=', $since)
            ->where('status', 'paid')
            ->sum('total');

        $topExperiences = DB::table('experience_bookings as b')
            ->join('experiences as e', 'e.id', '=', 'b.experience_id')
            ->where('b.vendor_id', $vendorId)
            ->where('b.created_at', '>=', $since)
            ->select('e.id', 'e.title', DB::raw('count(*) as bookings'))
            ->groupBy('e.id', 'e.title')
            ->orderByDesc('bookings')
            ->limit(5)
            ->get();

        $recentBookings = DB::table('experience_bookings as b')
            ->join('experiences as e', 'e.id', '=', 'b.experience_id')
            ->where('b.vendor_id', $vendorId)
            ->orderByDesc('b.created_at')
            ->select('b.id', 'b.booking_ref', 'b.status', 'b.total', 'b.currency', 'b.created_at', 'e.title as experience_title')
            ->limit(8)
            ->get();

        return response()->json([
            'status_counts' => $statusCounts,
            'bookings_30d' => $bookings30d,
            'revenue_30d' => $revenue30d,
            'top_experiences' => $topExperiences,
            'recent_bookings' => $recentBookings,
        ]);
    }
    public function index(Request $request): JsonResponse
    {
        $vendorId = (int) $request->attributes->get('vendor_id');

        $experiences = DB::table('experiences as e')
            ->leftJoin('experience_types as t', 't.id', '=', 'e.type_id')
            ->where('e.vendor_id', $vendorId)
            ->orderByDesc('e.created_at')
            ->select([
                'e.id',
                'e.title',
                'e.status',
                'e.base_price',
                'e.currency',
                'e.location_name',
                'e.cover_media_url',
                'e.booking_mode',
                't.name as type_name',
            ])
            ->get();

        return response()->json(['experiences' => $experiences]);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $vendorId = (int) $request->attributes->get('vendor_id');

        $experience = DB::table('experiences')
            ->where('id', $id)
            ->where('vendor_id', $vendorId)
            ->first();

        if (!$experience) {
            return response()->json(['message' => 'Experience not found'], 404);
        }

        $paidCount = DB::table('experience_bookings')
            ->where('experience_id', $id)
            ->where('status', 'paid')
            ->count();
        $experience->booking_mode_locked = $paidCount > 0;

        $policyId = DB::table('experience_policy')
            ->where('experience_id', $id)
            ->value('policy_id');
        $experience->policy_id = $policyId;

        $vibes = DB::table('experience_experience_vibes as ev')
            ->join('experience_vibes as v', 'v.id', '=', 'ev.vibe_id')
            ->where('ev.experience_id', $id)
            ->select('v.id', 'v.code', 'v.name')
            ->get();

        $tags = DB::table('experience_tags as t')
            ->join('experience_categories as c', 'c.id', '=', 't.category_id')
            ->where('t.experience_id', $id)
            ->select('c.type', 'c.code', 'c.label')
            ->get();

        return response()->json([
            'experience' => $experience,
            'vibes' => $vibes,
            'tags' => $tags,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $vendorId = (int) $request->attributes->get('vendor_id');

        $data = $request->validate([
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
            'vendor_id' => $vendorId,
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
            'status' => 'pending_approval',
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
        $vendorId = (int) $request->attributes->get('vendor_id');

        $data = $request->validate([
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

        $experience = DB::table('experiences')->where('id', $id)->where('vendor_id', $vendorId)->first();
        if (!$experience) {
            return response()->json(['message' => 'Experience not found'], 404);
        }

        if (array_key_exists('gallery_media_json', $data) && is_array($data['gallery_media_json'])) {
            $data['gallery_media_json'] = json_encode($data['gallery_media_json']);
        }

        $paidCount = DB::table('experience_bookings')->where('experience_id', $id)->where('status', 'paid')->count();
        if ($paidCount > 0 && array_key_exists('booking_mode', $data)) {
            $currentMode = $experience->booking_mode ?: 'slot';
            if ($data['booking_mode'] !== $currentMode) {
                return response()->json(['message' => 'Booking mode is locked once paid bookings exist.'], 400);
            }
        }

        DB::table('experiences')->where('id', $id)->update([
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
            'booking_mode' => $data['booking_mode'] ?? $experience->booking_mode,
            'can_have_cashback' => (bool) ($data['can_have_cashback'] ?? false),
            'cashback_percentage' => $data['cashback_percentage'] ?? null,
            'can_have_miles' => (bool) ($data['can_have_miles'] ?? false),
            'status' => $experience->status === 'approved' ? $experience->status : 'pending_approval',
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

    public function storeSlot(Request $request, int $experienceId): JsonResponse
    {
        $vendorId = (int) $request->attributes->get('vendor_id');

        $experience = DB::table('experiences')->where('id', $experienceId)->where('vendor_id', $vendorId)->first();
        if (!$experience) {
            return response()->json(['message' => 'Experience not found'], 404);
        }

        $data = $request->validate([
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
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

    public function slots(Request $request): JsonResponse
    {
        $vendorId = (int) $request->attributes->get('vendor_id');

        $slots = DB::table('experience_slots as s')
            ->join('experiences as e', 'e.id', '=', 's.experience_id')
            ->where('e.vendor_id', $vendorId)
            ->orderByDesc('s.start_at')
            ->select([
                's.id',
                's.start_at',
                's.end_at',
                's.capacity_total',
                's.capacity_booked',
                's.price_override',
                's.status',
                'e.title as experience_title',
            ])
            ->get();

        return response()->json(['slots' => $slots]);
    }

    public function storeAddon(Request $request, int $experienceId): JsonResponse
    {
        $vendorId = (int) $request->attributes->get('vendor_id');

        $experience = DB::table('experiences')->where('id', $experienceId)->where('vendor_id', $vendorId)->first();
        if (!$experience) {
            return response()->json(['message' => 'Experience not found'], 404);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'max_qty' => ['nullable', 'integer', 'min:1'],
            'active' => ['required', 'boolean'],
        ]);

        $id = DB::table('experience_addons')->insertGetId([
            'experience_id' => $experienceId,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'max_qty' => $data['max_qty'] ?? null,
            'active' => $data['active'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['id' => $id], 201);
    }

    public function addons(Request $request): JsonResponse
    {
        $vendorId = (int) $request->attributes->get('vendor_id');

        $addons = DB::table('experience_addons as a')
            ->join('experiences as e', 'e.id', '=', 'a.experience_id')
            ->where('e.vendor_id', $vendorId)
            ->orderByDesc('a.created_at')
            ->select([
                'a.id',
                'a.name',
                'a.description',
                'a.price',
                'a.max_qty',
                'a.active',
                'e.title as experience_title',
                'e.currency',
            ])
            ->get();

        return response()->json(['addons' => $addons]);
    }

    public function bookings(Request $request): JsonResponse
    {
        $vendorId = (int) $request->attributes->get('vendor_id');

        $bookings = DB::table('experience_bookings as b')
            ->join('experiences as e', 'e.id', '=', 'b.experience_id')
            ->join('users as u', 'u.id', '=', 'b.user_id')
            ->where('b.vendor_id', $vendorId)
            ->orderByDesc('b.created_at')
            ->select([
                'b.id',
                'b.booking_ref',
                'b.status',
                'b.total',
                'b.currency',
                'b.created_at',
                'b.guests_count',
                'e.title as experience_title',
                'u.name as user_name',
                'u.email as user_email',
            ])
            ->get();

        return response()->json(['bookings' => $bookings]);
    }

    public function tickets(Request $request): JsonResponse
    {
        $vendorId = (int) $request->attributes->get('vendor_id');

        $tickets = DB::table('experience_tickets as t')
            ->join('experience_bookings as b', 'b.id', '=', 't.booking_id')
            ->join('experiences as e', 'e.id', '=', 'b.experience_id')
            ->where('b.vendor_id', $vendorId)
            ->orderByDesc('t.created_at')
            ->select([
                't.id',
                't.qr_token',
                't.status',
                't.validated_at',
                'b.booking_ref',
                'e.title as experience_title',
            ])
            ->get();

        return response()->json(['tickets' => $tickets]);
    }

    public function policies(): JsonResponse
    {
        $policies = DB::table('cancellation_policies')
            ->where('active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'cancel_before_hours', 'refund_percent', 'voucher_instead']);

        return response()->json(['policies' => $policies]);
    }

    private function resolveCategoryIds(array $codes, string $type): array
    {
        return DB::table('experience_categories')
            ->where('type', $type)
            ->whereIn('code', $codes)
            ->pluck('id')
            ->map(fn ($v) => (int) $v)
            ->all();
    }

    private function syncTags(int $experienceId, array $categoryIds): void
    {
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
}
