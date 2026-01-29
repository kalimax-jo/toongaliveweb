<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantProfile;
use App\Models\Vendor;
use Illuminate\Http\Request;

class RestaurantBookingController extends Controller
{
    public function vendors()
    {
        $vendors = Vendor::query()
            ->orderBy('business_name')
            ->get(['id', 'business_name', 'restaurant_enabled']);

        return response()->json(['vendors' => $vendors]);
    }

    public function show(Vendor $vendor)
    {
        $profile = RestaurantProfile::firstOrCreate(
            ['vendor_id' => $vendor->id],
            []
        );

        return response()->json([
            'vendor' => $vendor->only(['id', 'business_name', 'restaurant_enabled']),
            'profile' => $profile
        ]);
    }

    public function update(Request $request, Vendor $vendor)
    {
        $validated = $request->validate([
            'restaurant_enabled' => ['nullable', 'boolean'],
            'name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'policies' => ['nullable', 'string'],
            'map_image_url' => ['nullable', 'string', 'max:1000'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['nullable', 'string', 'max:1000'],
            'menu' => ['nullable', 'array'],
            'menu.*.name' => ['required_with:menu', 'string', 'max:255'],
            'menu.*.price' => ['nullable', 'string', 'max:50'],
            'menu.*.description' => ['nullable', 'string', 'max:1000'],
            'services' => ['nullable', 'array'],
            'services.*.name' => ['required_with:services', 'string', 'max:255'],
            'services.*.description' => ['nullable', 'string', 'max:1000'],
            'layout' => ['nullable', 'array'],
            'layout.tables' => ['nullable', 'array'],
            'layout.tables.*.id' => ['nullable', 'string', 'max:50'],
            'layout.tables.*.label' => ['nullable', 'string', 'max:50'],
            'layout.tables.*.seats' => ['nullable', 'integer', 'min:1', 'max:40'],
            'layout.tables.*.x' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'layout.tables.*.y' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'layout.tables.*.w' => ['nullable', 'numeric', 'min:2', 'max:100'],
            'layout.tables.*.h' => ['nullable', 'numeric', 'min:2', 'max:100'],
            'layout.tables.*.rotation' => ['nullable', 'numeric', 'min:0', 'max:360'],
            'layout.paths' => ['nullable', 'array'],
            'layout.paths.*.id' => ['nullable', 'string', 'max:50'],
            'layout.paths.*.points' => ['nullable', 'array'],
            'layout.paths.*.points.*.x' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'layout.paths.*.points.*.y' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        if (array_key_exists('restaurant_enabled', $validated)) {
            $vendor->restaurant_enabled = (bool) $validated['restaurant_enabled'];
            $vendor->save();
        }

        $profile = RestaurantProfile::firstOrCreate(['vendor_id' => $vendor->id], []);
        $profile->fill(collect($validated)->except('restaurant_enabled')->toArray());
        $profile->save();

        return response()->json([
            'vendor' => $vendor->only(['id', 'business_name', 'restaurant_enabled']),
            'profile' => $profile->fresh()
        ]);
    }
}
