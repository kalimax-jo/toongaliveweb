<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Support\Facades\Auth;

class VendorDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $vendor = $userId ? Vendor::where('user_id', $userId)->first() : null;
        $vendorName = $vendor?->business_name ?? 'Vendor';
        return view('vendor.dashboard', compact('vendorName'));
    }
}
