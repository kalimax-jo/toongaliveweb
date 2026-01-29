<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExperienceEventController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $limit = max(1, min(200, (int) $request->input('limit', 50)));

        $query = DB::table('experience_user_events as ev')
            ->leftJoin('experiences as e', 'e.id', '=', 'ev.experience_id')
            ->where('ev.user_id', $userId)
            ->orderByDesc('ev.created_at')
            ->select([
                'ev.id',
                'ev.event_type',
                'ev.experience_id',
                'ev.vendor_id',
                'ev.vibe_code',
                'ev.occasion_code',
                'ev.curated_day_code',
                'ev.type_code',
                'ev.location_name',
                'ev.price_band',
                'ev.rating_value',
                'ev.created_at',
                'e.title as experience_title',
            ]);

        if ($request->filled('event_type')) {
            $query->where('ev.event_type', $request->input('event_type'));
        }

        if ($request->filled('from')) {
            $query->where('ev.created_at', '>=', $request->input('from'));
        }
        if ($request->filled('to')) {
            $query->where('ev.created_at', '<=', $request->input('to'));
        }

        $events = $query->limit($limit)->get();

        return response()->json(['events' => $events]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'experience_id' => ['required', 'integer', 'exists:experiences,id'],
            'event_type' => ['required', 'string', 'in:view_card,open_details,save,skip,share,start_booking,payment_success,cancel_booking,rate'],
            'rating_value' => ['nullable', 'integer', 'min:1', 'max:5'],
        ]);

        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $experience = DB::table('experiences as e')
            ->leftJoin('experience_types as t', 't.id', '=', 'e.type_id')
            ->where('e.id', $data['experience_id'])
            ->select('e.id', 'e.vendor_id', 'e.location_name', 'e.base_price', 't.code as type_code')
            ->first();

        if (!$experience) {
            return response()->json(['message' => 'Experience not found'], 404);
        }

        $tags = DB::table('experience_tags as et')
            ->join('experience_categories as c', 'c.id', '=', 'et.category_id')
            ->where('et.experience_id', $experience->id)
            ->get(['c.type', 'c.code']);

        $vibeCode = DB::table('experience_experience_vibes as ev')
            ->join('experience_vibes as v', 'v.id', '=', 'ev.vibe_id')
            ->where('ev.experience_id', $experience->id)
            ->orderBy('v.sort_order')
            ->orderBy('v.name')
            ->value('v.code');

        $occasionCode = $tags->firstWhere('type', 'occasion')->code ?? null;
        $curatedDayCode = $tags->firstWhere('type', 'curated_day')->code ?? null;

        $rating = null;
        if ($data['event_type'] === 'rate') {
            $rating = (int) ($data['rating_value'] ?? 0);
        }

        $priceBand = $this->priceBand((float) ($experience->base_price ?? 0));

        $eventId = DB::table('experience_user_events')->insertGetId([
            'user_id' => $userId,
            'event_type' => $data['event_type'],
            'experience_id' => $experience->id,
            'vendor_id' => $experience->vendor_id,
            'vibe_code' => $vibeCode,
            'occasion_code' => $occasionCode,
            'curated_day_code' => $curatedDayCode,
            'type_code' => $experience->type_code,
            'location_name' => $experience->location_name,
            'price_band' => $priceBand,
            'rating_value' => $rating,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->updateExposure($userId, (int) $experience->id, $data['event_type']);

        return response()->json(['id' => $eventId], 201);
    }

    private function updateExposure(int $userId, int $experienceId, string $eventType): void
    {
        if (!in_array($eventType, ['view_card', 'open_details', 'save', 'skip'], true)) {
            return;
        }

        $row = DB::table('experience_user_feed_exposures')
            ->where('user_id', $userId)
            ->where('experience_id', $experienceId)
            ->first();

        $now = now();
        $updates = [
            'last_exposed_at' => $now,
            'last_action' => $eventType === 'open_details' ? 'open_details' : $eventType,
            'updated_at' => $now,
        ];

        if ($eventType === 'skip') {
            $updates['cooldown_until'] = $now->copy()->addDays(3);
        } elseif ($row && $row->exposed_count >= 3 && ($row->last_action ?? 'none') === 'none') {
            $updates['cooldown_until'] = $now->copy()->addDays(2);
        }

        if ($row) {
            DB::table('experience_user_feed_exposures')
                ->where('id', $row->id)
                ->update(array_merge($updates, [
                    'exposed_count' => (int) $row->exposed_count + 1,
                ]));
        } else {
            DB::table('experience_user_feed_exposures')->insert([
                'user_id' => $userId,
                'experience_id' => $experienceId,
                'exposed_count' => 1,
                'last_exposed_at' => $now,
                'last_action' => $updates['last_action'],
                'cooldown_until' => $updates['cooldown_until'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function priceBand(float $price): string
    {
        if ($price < 5000) {
            return 'low';
        }
        if ($price < 20000) {
            return 'mid';
        }
        if ($price < 50000) {
            return 'high';
        }
        return 'premium';
    }
}
