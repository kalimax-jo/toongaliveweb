<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Vendor;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;

class ProductController extends Controller
{
    /**
     * Display a listing of products for admin management.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // Get filter parameters
        $status = $request->get('status', 'all');
        $category_id = $request->get('category', null);
        $vendor_id = $request->get('vendor', null);
        $search = $request->get('search', '');
        
        // Start query builder
        $query = Product::with(['category', 'vendor', 'images']);
        
        // Apply filters
        if ($status !== 'all') {
            // Use the model abstraction to support different status columns
            $query->whereProductStatus($status);
        }
        
        if ($category_id) {
            $query->where('category_id', $category_id);
        }
        
        if ($vendor_id) {
            $query->where('vendor_id', $vendor_id);
        }
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }
        
        // Get products with pagination
        $products = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Get categories and vendors for filter dropdowns
        $categories = Category::orderBy('name')->get();
        $vendors = Vendor::orderBy('business_name')->get();
        
        return view('admin.products.index', compact(
            'products', 
            'categories', 
            'vendors', 
            'status', 
            'category_id', 
            'vendor_id', 
            'search'
        ));
    }
    
    /**
     * Show the form for editing the specified product.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $product = Product::with(['category', 'vendor', 'images'])->findOrFail($id);
        $categories = Category::orderBy('name')->get();
        
        return view('admin.products.edit', compact('product', 'categories'));
    }
    
    /**
     * Update the specified product in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Use the form request rules but validate here so this method can be
        // called programmatically (e.g., by scripts) without requiring a
        // concrete FormRequest instance.
        $rules = (new \App\Http\Requests\ProductSaveRequest())->rules();
        // Adjust slug unique rule for updates
        if ($id && isset($rules['slug'])) {
            $rules['slug'] = 'nullable|string|max:255|unique:products,slug,' . $id;
        }
        $validated = $request->validate($rules);

        // Ensure checkbox boolean fields are present (when unchecked HTML
        // doesn't send them). Normalize commonly-used boolean names so the
        // model mapping can reliably read true/false.
        $boolDefaults = ['cashback_enabled', 'miles_enabled', 'can_have_cashback', 'can_have_miles', 'featured', 'is_featured'];
        foreach ($boolDefaults as $b) {
            if (!array_key_exists($b, $validated)) {
                $validated[$b] = false;
            } else {
                $validated[$b] = (bool) $validated[$b];
            }
        }
        
        // Delegate mapping/filtering to the model so it can adapt to the current schema
        $toUpdate = Product::filterAttributesForSave($validated);

        // Capture before state (use toArray so model accessors are included)
        $before = $product->toArray();

        $product->update($toUpdate);

        // Refresh and capture after state
        $product->refresh();
        $after = $product->toArray();

        // Compute a simple diff for key fields to help debug what actually changed
        $keysToCheck = [
            'name','slug','price','sale_price','quantity','stock_quantity',
            'commission_rate','can_have_cashback','cashback_percentage',
            'can_have_miles','status','product_status','approval_status',
            'featured','is_featured','attributes'
        ];

        $diffs = [];
        foreach ($keysToCheck as $k) {
            $b = $before[$k] ?? null;
            $a = $after[$k] ?? null;
            // Normalize booleans and nulls for clearer comparison
            if (is_bool($b)) $b = $b ? '1' : '0';
            if (is_bool($a)) $a = $a ? '1' : '0';
            if ($b !== $a) {
                $diffs[$k] = ['before' => $b, 'after' => $a];
            }
        }

        if (!empty($diffs)) {
            // Flash diffs to session so Blade view can display them for debugging
            session()->flash('product_update_debug', $diffs);
        }
        
        $incomingFiles = $request->file('new_images');
        $hasIncomingFiles = $incomingFiles && (is_array($incomingFiles) ? count($incomingFiles) > 0 : true);

        if ($hasIncomingFiles) {
            $product->loadMissing('images');
            foreach ($product->images as $image) {
                if (Storage::exists('public/' . $image->path)) {
                    Storage::delete('public/' . $image->path);
                }
                $image->delete();
            }
            if (!empty($product->featured_image) && Storage::exists('public/' . $product->featured_image)) {
                Storage::delete('public/' . $product->featured_image);
            }
            $product->update(['featured_image' => null]);
        } elseif ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $image = ProductImage::find($imageId);
                if ($image) {
                    if (Storage::exists('public/' . $image->path)) {
                        Storage::delete('public/' . $image->path);
                    }
                    $image->delete();
                }
            }
        }
        
        // Handle new image uploads (single image only)
        if ($request->hasFile('new_images')) {
            $files = $request->file('new_images');
            if ($files instanceof \Illuminate\Http\UploadedFile) {
                $files = [$files];
            }
            if (is_array($files) && count($files) > 0) {
                $imageFile = $files[0];
                $path = $imageFile->store('products/' . $product->id, 'public');
                
                $image = new ProductImage([
                    'path' => $path,
                    'title' => $product->name,
                    'alt' => $product->name,
                    'is_featured' => true,
                ]);
                
                $product->images()->save($image);
                $product->update(['featured_image' => $path]);
            }
        }
        
        return redirect()->route('admin.products')->with('success', 'Product updated successfully');
    }
    
    /**
     * Change the status of a product.
     *
     * @param  Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateStatus(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $validated = $request->validate([
            'status' => 'required|string|in:pending,approved,rejected'
        ]);
        
        $statusCol = Product::productStatusColumn();
        if ($statusCol) {
            $product->update([$statusCol => Product::resolveStatusValue($validated['status'])]);
        } else {
            $product->update(['status' => $validated['status']]);
        }
        
        return redirect()->back()->with('success', 'Product status updated');
    }
    
    /**
     * Remove the specified product from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        // Add logic to handle image deletion if needed
        $product->delete();
        
        return redirect()->route('admin.products')->with('success', 'Product deleted successfully');
    }
    
    /**
     * Bulk action on multiple products.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\Response
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'product_ids' => 'required|array',
            'product_ids.*' => 'exists:products,id',
            'action' => 'required|in:activate,deactivate,delete'
        ]);
        
        $count = 0;
        
        foreach ($validated['product_ids'] as $id) {
            $product = Product::find($id);
            
            if ($product) {
                switch ($validated['action']) {
                    case 'activate':
                        $product->update(['status' => 'active']);
                        break;
                    case 'deactivate':
                        $product->update(['status' => 'inactive']);
                        break;
                    case 'delete':
                        // Add logic to handle image deletion if needed
                        $product->delete();
                        break;
                }
                
                $count++;
            }
        }
        
        $message = "{$count} products have been updated";
        return redirect()->back()->with('success', $message);
    }
}
