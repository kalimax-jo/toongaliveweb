<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PartnerOffer;
use App\Services\MilesService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StorefrontOfferController extends Controller
{
    /**
     * Public list of available partner offers for shoppers.
     */
    public function index(Request $request)
    {
        $query = PartnerOffer::with('partner')->available()->orderByDesc('created_at');

        if ($request->filled('search')) {
            $term = trim((string) $request->input('search'));
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            });
        }

        $perPage = max(1, min(50, (int) $request->get('per_page', 12)));
        $offers = $query->paginate($perPage);

        $offers->getCollection()->transform(function ($offer) {
            $offer->image_url = $offer->image_url; // accessor for full URL
            $offer->partner_name = $offer->partner->company_name ?? null;
            $offer->partner_logo = $offer->partner && $offer->partner->logo
                ? (str_starts_with($offer->partner->logo, ['http://','https://'])
                    ? $offer->partner->logo
                    : url('storage/'.$offer->partner->logo))
                : null;
            $offer->is_expiring_soon = $offer->is_expiring_soon;
            $offer->is_expired = $offer->is_expired;
            return $offer;
        });

        return response()->json(['offers' => $offers]);
    }

    /**
     * Redeem a single offer using shopper miles (auth required).
     */
    public function redeem(Request $request, $id, MilesService $milesService)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Authentication required'], 401);
        }

        try {
            $result = DB::transaction(function () use ($id, $user, $milesService) {
                $offer = PartnerOffer::whereKey($id)
                    ->available()
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($offer->quantity_available !== null && $offer->quantity_redeemed >= $offer->quantity_available) {
                    return response()->json(['message' => 'Offer is no longer available'], 409);
                }

                $miles = (float) $offer->miles_required;
                $redeemed = $milesService->redeemMiles(
                    $user->id,
                    $miles,
                    "Redeemed offer: {$offer->title}",
                    'offer',
                    $offer->id
                );

                if (!$redeemed) {
                    return response()->json(['message' => 'Insufficient miles or redemption failed'], 400);
                }

                $offer->quantity_redeemed = ($offer->quantity_redeemed ?? 0) + 1;
                if ($offer->quantity_available !== null && $offer->quantity_redeemed >= $offer->quantity_available) {
                    $offer->status = 'inactive';
                }
                $offer->save();

                return response()->json([
                    'message' => 'Offer redeemed successfully',
                    'offer_id' => $offer->id,
                    'remaining' => $offer->quantity_available !== null
                        ? max(0, $offer->quantity_available - $offer->quantity_redeemed)
                        : null
                ]);
            });

            return $result;
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Offer not found or unavailable'], 404);
        } catch (\Throwable $e) {
            \Log::error('Offer redemption failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to redeem offer'], 500);
        }
    }
}
