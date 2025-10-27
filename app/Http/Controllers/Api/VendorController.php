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

    /**
     * Get vendor's products
     */
    public function products(Request $request)
    {
        $products = $request->user()->products()
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return response()->json($products);
    }

    /**
     * Create a new product
     */
    public function createProduct(Request $request)
    {
        // Get the vendor record
        $vendor = Vendor::where('user_id', $request->user()->id)
                       ->where('status', 'approved')
                       ->first();
                       
        if (!$vendor) {
            return response()->json(['message' => 'Vendor account not found or not approved'], 403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'featured_image' => 'nullable|string',
            'quantity' => 'required|integer|min:0'
        ]);

        $product = $vendor->products()->create([
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'featured_image' => $request->featured_image,
            'quantity' => $request->quantity,
            'status' => 'pending',
            'product_status' => 'inactive'
        ]);

        return response()->json($product, 201);
    }

    /**
     * Update a product
     */
    public function updateProduct(Request $request, $id)
    {
        $product = $request->user()->products()->findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'featured_image' => 'nullable|string',
            'quantity' => 'required|integer|min:0'
        ]);

        $product->update([
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'featured_image' => $request->featured_image,
            'quantity' => $request->quantity
        ]);

        return response()->json($product);
    }

    /**
     * Get a specific product
     */
    public function getProduct(Request $request, $id)
    {
        $product = $request->user()->products()->findOrFail($id);
        return response()->json($product);
    }

    /**
     * Delete a product
     */
    public function deleteProduct(Request $request, $id)
    {
        $product = $request->user()->products()->findOrFail($id);
        $product->delete();
        return response()->json(['message' => 'Product deleted successfully']);
    }
}