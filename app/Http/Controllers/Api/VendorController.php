<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    /**
     * Get all vendors.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categoryId = request()->query('category_id');

        $query = Vendor::query()->orderBy('business_name')->where('status', 'approved');

        if ($categoryId) {
            // vendors that are linked to the provided category via the pivot table
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });
        }

        return $query->get();
    }
}