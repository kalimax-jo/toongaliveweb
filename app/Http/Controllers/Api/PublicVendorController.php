<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vendor;

class PublicVendorController extends Controller
{
    /**
     * Lightweight list of approved vendors for public UI selects.
     */
    public function simple()
    {
        $vendors = Vendor::query()
            ->where('status', 'approved')
            ->orderBy('business_name')
            ->get(['id','business_name','commission_rate','logo']);

        return response()->json([
            'vendors' => $vendors->map(function ($v) {
                return [
                    'id' => $v->id,
                    'name' => $v->business_name,
                    'commission_rate' => $v->commission_rate,
                    'logo' => $v->logo_url ?? $v->logo,
                ];
            }),
        ]);
    }
}

