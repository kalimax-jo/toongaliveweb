<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExperienceFeedController extends Controller
{
    public function feed(Request $request): JsonResponse
    {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $limit = max(5, min(50, (int) $request->input('limit', 20)));
        $now = now();

        $profile = DB::table('experience_user_preference_profiles')
            ->where('user_id', $userId)
            ->first();

        $scores = [
            'vibe' => $this->decodeScores($profile?->vibe_scores_json),
            'occasion' => $this->decodeScores($profile?->occasion_scores_json),
            'curated_day' => $this->decodeScores($profile?->curated_day_scores_json),
            'vendor' => $this->decodeScores($profile?->vendor_scores_json),
            'location' => $this->decodeScores($profile?->location_scores_json),
            'price_band' => $this->decodeScores($profile?->price_band_scores_json),
            'type' => $this->decodeScores($profile?->type_scores_json),
        ];

        $cooldown = DB::table('experience_user_feed_exposures')
            ->where('user_id', $userId)
            ->whereNotNull('cooldown_until')
            ->where('cooldown_until', '>', $now)
            ->pluck('experience_id')
            ->all();

        $experiences = DB::table('experiences as e')
            ->leftJoin('vendors as v', 'v.id', '=', 'e.vendor_id')
            ->leftJoin('experience_types as t', 't.id', '=', 'e.type_id')
            ->where('e.status', 'published')
            ->when(!empty($cooldown), fn ($q) => $q->whereNotIn('e.id', $cooldown))
            ->orderByDesc('e.created_at')
            ->limit(200)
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
        $tagMap = $this->tagsByExperience($experienceIds);
        $trending = $this->trendingScores($experienceIds);

        $scored = $experiences->map(function ($row) use ($scores, $vibeMap, $tagMap, $trending) {
            $score = 0;
            $score += $scores['vendor'][$row->vendor_id] ?? 0;
            $score += $scores['location'][$row->location_name] ?? 0;
            $score += $scores['type'][$row->type_code] ?? 0;
            $score += $scores['price_band'][$this->priceBand((float) $row->base_price)] ?? 0;

            $vibes = $vibeMap[$row->id] ?? [];
            foreach ($vibes as $v) {
                $score += $scores['vibe'][$v['code']] ?? 0;
            }

            $tags = $tagMap[$row->id] ?? [];
            foreach ($tags as $tag) {
                if ($tag['type'] === 'occasion') {
                    $score += $scores['occasion'][$tag['code']] ?? 0;
                }
                if ($tag['type'] === 'curated_day') {
                    $score += $scores['curated_day'][$tag['code']] ?? 0;
                }
            }

            $score += $trending[$row->id] ?? 0;

            return [
                'score' => $score,
                'experience' => [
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
                    'vibes' => $vibes,
                    'tags' => $tags,
                ],
            ];
        });

        $sorted = $scored->sortByDesc('score')->values();

        $primaryCount = (int) round($limit * 0.6);
        $secondaryCount = (int) round($limit * 0.3);
        $exploreCount = max(0, $limit - $primaryCount - $secondaryCount);

        $personalized = $sorted->slice(0, $primaryCount)->values();
        $secondary = $sorted->slice($primaryCount, $secondaryCount)->values();
        $explore = $sorted->slice($primaryCount + $secondaryCount, $exploreCount)->values();

        $feed = $personalized->concat($secondary)->concat($explore)->pluck('experience')->values();

        return response()->json([
            'data' => $feed,
            'meta' => [
                'limit' => $limit,
                'personalized' => $personalized->count(),
                'secondary' => $secondary->count(),
                'explore' => $explore->count(),
            ],
        ]);
    }

    private function decodeScores($json): array
    {
        if (!$json) {
            return [];
        }
        if (is_array($json)) {
            return $json;
        }
        $decoded = json_decode($json, true);
        return is_array($decoded) ? $decoded : [];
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
            ->get();

        $map = [];
        foreach ($rows as $row) {
            $map[$row->experience_id][] = [
                'id' => $row->id,
                'code' => $row->code,
                'name' => $row->name,
                'icon' => $row->icon,
            ];
        }
        return $map;
    }

    private function tagsByExperience(array $experienceIds): array
    {
        if (empty($experienceIds)) {
            return [];
        }
        $rows = DB::table('experience_tags as t')
            ->join('experience_categories as c', 'c.id', '=', 't.category_id')
            ->whereIn('t.experience_id', $experienceIds)
            ->select('t.experience_id', 'c.type', 'c.code', 'c.label')
            ->get();

        $map = [];
        foreach ($rows as $row) {
            $map[$row->experience_id][] = [
                'type' => $row->type,
                'code' => $row->code,
                'label' => $row->label,
            ];
        }
        return $map;
    }

    private function trendingScores(array $experienceIds): array
    {
        if (empty($experienceIds)) {
            return [];
        }

        $since = now()->subDays(7)->toDateString();
        $rows = DB::table('experience_popularity_daily')
            ->whereIn('experience_id', $experienceIds)
            ->where('date', '>=', $since)
            ->select('experience_id')
            ->selectRaw('sum(bookings_paid) * 5 + sum(saves) * 2 + sum(views) * 0.5 + coalesce(avg(avg_rating),0) * 2 as score')
            ->groupBy('experience_id')
            ->get();

        $map = [];
        foreach ($rows as $row) {
            $map[$row->experience_id] = (float) $row->score;
        }
        return $map;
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
