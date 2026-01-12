<?php

namespace App\Http\Controllers;

use App\Models\ReelProduct;
use Illuminate\Http\Request;

class PublicOfferController extends Controller
{
    public function show($id)
    {
        $offer = ReelProduct::with([
            'reel',
            'reel.vendorProfile',
            'reel.vendor',
            'vendor',
            'product',
            'ticket',
            'ticket.seats',
        ])->findOrFail($id);

        // Optional: enforce published/active
        if (strtolower($offer->status ?? '') === 'draft' || !$offer->is_active) {
            abort(404);
        }

        $vendor = $offer->reel->vendorProfile
            ?? $offer->vendor
            ?? $offer->reel->vendor
            ?? null;
        $vendorName = $vendor->business_name ?? $vendor->name ?? $vendor->contact_name ?? null;

        return view('offers.show', [
            'offer' => $offer,
            'vendorName' => $vendorName,
        ]);
    }
}
