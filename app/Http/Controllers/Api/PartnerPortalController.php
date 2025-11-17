<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\Partner;
use App\Models\PartnerOffer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnerPortalController extends Controller
{
    protected function currentPartner(?Request $request = null): Partner
    {
        $req = $request ?? request();
        $partnerId = $req->attributes->get('partner_id');
        return Partner::findOrFail($partnerId);
    }

    public function overview(Request $request)
    {
        $partner = $this->currentPartner($request);

        $activeOffers = PartnerOffer::where('partner_id', $partner->id)
            ->where('status', 'active')
            ->count();

        $pendingOffers = PartnerOffer::where('partner_id', $partner->id)
            ->where('status', 'pending')
            ->count();

        $latestOffers = PartnerOffer::where('partner_id', $partner->id)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $adMetrics = $this->buildAdMetrics($partner->id);

        return response()->json([
            'stats' => [
                'active_offers' => $activeOffers,
                'pending_offers' => $pendingOffers,
                'running_ads' => $adMetrics['running_ads'],
                'channels' => $adMetrics['channel_counts'],
            ],
            'recent_offers' => $latestOffers,
            'ad_reports' => $adMetrics['report'],
        ]);
    }

    public function offers(Request $request)
    {
        $partner = $this->currentPartner($request);
        $query = PartnerOffer::where('partner_id', $partner->id)->orderByDesc('created_at');

        $status = strtolower((string) $request->get('status', ''));
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $perPage = min(50, max(5, (int) $request->get('per_page', 15)));
        $offers = $query->paginate($perPage);
        return response()->json(['offers' => $offers]);
    }

    public function storeOffer(Request $request)
    {
        $partner = $this->currentPartner($request);
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'miles_required' => 'required|numeric|min:1',
            'value' => 'required|numeric|min:0',
            'quantity_available' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:starts_at',
            'image' => 'nullable|image|max:4096',
        ]);

        $payload = $data + [
            'partner_id' => $partner->id,
            'status' => 'pending',
        ];

        if ($request->hasFile('image')) {
            $payload['image'] = $request->file('image')->store('partners/offers', 'public');
        }

        $offer = PartnerOffer::create($payload);

        return response()->json([
            'message' => 'Offer submitted for review.',
            'offer' => $offer,
        ], 201);
    }

    public function updateOffer(Request $request, $id)
    {
        $partner = $this->currentPartner($request);
        $offer = PartnerOffer::where('partner_id', $partner->id)->findOrFail($id);

        $data = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'miles_required' => 'sometimes|required|numeric|min:1',
            'value' => 'sometimes|required|numeric|min:0',
            'quantity_available' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:starts_at',
            'status' => 'nullable|in:pending,active,inactive',
            'image' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            if ($offer->image) {
                Storage::disk('public')->delete($offer->image);
            }
            $data['image'] = $request->file('image')->store('partners/offers', 'public');
        }

        $offer->fill($data);
        $offer->save();

        return response()->json([
            'message' => 'Offer updated.',
            'offer' => $offer->fresh(),
        ]);
    }

    public function adReports(Request $request)
    {
        $partner = $this->currentPartner($request);
        $metrics = $this->buildAdMetrics($partner->id);
        return response()->json($metrics);
    }

    protected function buildAdMetrics(int $partnerId): array
    {
        $ads = Ad::where('partner_id', $partnerId)->get();

        $report = [
            'impressions' => 0,
            'clicks' => 0,
            'engagements' => 0,
        ];

        $channelCounts = [];
        $runningAds = 0;
        $now = now();

        foreach ($ads as $ad) {
            $metrics = $ad->metrics ?? [];
            $report['impressions'] += (int) ($metrics['impressions'] ?? 0);
            $report['clicks'] += (int) ($metrics['clicks'] ?? 0);
            $report['engagements'] += (int) ($metrics['engagements'] ?? 0);

            foreach ((array) ($ad->channels ?? []) as $channel) {
                $key = strtolower($channel);
                $channelCounts[$key] = ($channelCounts[$key] ?? 0) + 1;
            }

            if (($ad->is_active ?? false) && (!$ad->end_at || $ad->end_at > $now)) {
                $runningAds++;
            }
        }

        return [
            'report' => $report,
            'channel_counts' => $channelCounts,
            'running_ads' => $runningAds,
        ];
    }
}
