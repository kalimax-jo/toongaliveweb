<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Vendor;
use App\Models\Subcategory;

class VendorProductController extends ProductController
{
    protected function vendorId(Request $request): int
    {
        return (int) $request->attributes->get('vendor_id');
    }

    public function index(Request $request)
    {
        $vendorId = $this->vendorId($request);
        $request->merge(['vendor' => $vendorId]);
        return parent::index($request);
    }

    public function show($id)
    {
        $vendorId = (int) request()->attributes->get('vendor_id');
        $product = Product::findOrFail($id);
        abort_unless((int) $product->vendor_id === $vendorId, 403, 'Unauthorized');
        // delegate to parent show
        return parent::show($id);
    }

    public function store(\App\Http\Requests\ProductSaveRequest $request)
    {
        $vendorId = $this->vendorId($request);
        try { \Log::info('VendorProductController@store resolved vendor', ['vendor_id' => $vendorId]); } catch (\Throwable $t) {}
        $request->merge(['vendor_id' => $vendorId]);
        // Force vendor-created products to start as pending for admin review
        $request->merge([
            'status' => 'pending',
            'approval_status' => 'pending',
            'product_status' => 'inactive'
        ]);

        // Enforce category assignment: vendor can only create under their allowed categories
        $vendor = Vendor::with('categories')->findOrFail($vendorId);
        $categoryId = (int) $request->input('category_id');
        $allowedCategoryIds = $vendor->categories->pluck('id')->map(fn($v) => (int)$v)->all();
        if ($vendor->category_id) { $allowedCategoryIds[] = (int) $vendor->category_id; }
        if (!in_array($categoryId, $allowedCategoryIds, true)) {
            \Log::warning('VendorProductController@store category rejected', [
                'vendor_id' => $vendorId,
                'category_id' => $categoryId,
                'allowed' => $allowedCategoryIds
            ]);
            // Return in validation-like shape so frontend can surface inline
            return response()->json(['errors' => ['category_id' => ['Category not allowed for vendor']]], 422);
        }
        if ($request->filled('subcategory_id')) {
            $subcat = Subcategory::find((int)$request->input('subcategory_id'));
            if (!$subcat || (int)$subcat->category_id !== $categoryId) {
                return response()->json(['errors' => ['subcategory_id' => ['Invalid subcategory for selected category']]], 422);
            }
        }
        try {
            return parent::store($request);
        } catch (\Illuminate\Validation\ValidationException $e) {
            try { \Log::warning('VendorProductController@store validation failed', ['errors' => $e->errors(), 'payload' => $request->except(['image_files'])]); } catch (\Throwable $t) {}
            throw $e;
        }
    }

    public function update(Request $request, $id)
    {
        $vendorId = $this->vendorId($request);
        $product = Product::findOrFail($id);
        abort_unless((int) $product->vendor_id === $vendorId, 403, 'Unauthorized');
        $request->merge(['vendor_id' => $vendorId]);
        // Prevent vendors from changing product statuses - preserve existing values
        $request->merge([
            'status' => $product->status,
            'approval_status' => $product->approval_status,
            'product_status' => $product->product_status
        ]);

        // Enforce category assignment on update when category provided
        if ($request->filled('category_id')) {
            $vendor = Vendor::with('categories')->findOrFail($vendorId);
            $categoryId = (int) $request->input('category_id');
            $allowedCategoryIds = $vendor->categories->pluck('id')->map(fn($v) => (int)$v)->all();
            if ($vendor->category_id) { $allowedCategoryIds[] = (int) $vendor->category_id; }
            if (!in_array($categoryId, $allowedCategoryIds, true)) {
                return response()->json(['errors' => ['category_id' => ['Category not allowed for vendor']]], 422);
            }
        }
        if ($request->filled('subcategory_id') && $request->filled('category_id')) {
            $subcat = Subcategory::find((int)$request->input('subcategory_id'));
            if (!$subcat || (int)$subcat->category_id !== (int)$request->input('category_id')) {
                return response()->json(['errors' => ['subcategory_id' => ['Invalid subcategory for selected category']]], 422);
            }
        }
        try {
            return parent::update($request, $id);
        } catch (\Illuminate\Validation\ValidationException $e) {
            try { \Log::warning('VendorProductController@update validation failed', ['errors' => $e->errors(), 'payload' => $request->except(['image_files'])]); } catch (\Throwable $t) {}
            throw $e;
        }
    }

    public function destroy($id)
    {
        $vendorId = (int) request()->attributes->get('vendor_id');
        $product = Product::findOrFail($id);
        abort_unless((int) $product->vendor_id === $vendorId, 403, 'Unauthorized');
        // Block deletion of approved/active products by vendor. Only admin may delete.
        try {
            if (method_exists($product, 'isActive') && $product->isActive()) {
                return response()->json(['message' => 'Approved products can only be deleted by an administrator.'], 403);
            }
            // Defensive: also check raw columns in case helper is unavailable
            $statusCol = \App\Models\Product::productStatusColumn();
            if ($statusCol) {
                $approvedVal = \App\Models\Product::resolveStatusValue('approved');
                if ((string) ($product->{$statusCol} ?? '') === (string) $approvedVal) {
                    return response()->json(['message' => 'Approved products can only be deleted by an administrator.'], 403);
                }
            }
        } catch (\Throwable $e) {
            // If any error occurs while checking, fail closed: do not allow deletion
            return response()->json(['message' => 'Unable to delete this product at the moment. Please contact support.'], 403);
        }
        return parent::destroy($id);
    }
}
