<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class PublicController extends Controller
{
    public function welcome()
    {
        // Get active categories
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('welcome-new', compact('categories'));
    }

    // API endpoint for top level categories (used by SPA clients)
    public function topCategoriesApi()
    {
    $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return response()->json($categories->map(function($c) {
            return [
                'id' => $c->id,
                'name' => $c->name,
                'slug' => $c->slug,
                'description' => $c->description,
                'product_count' => method_exists($c, 'getActiveProductsCount') ? $c->getActiveProductsCount() : null,
            ];
        }));
    }
    
    public function categoryLanding($slug)
    {
        // Find the category by slug
        $category = Category::where('slug', $slug)->first();
        
        if (!$category) {
            abort(404, 'Category not found');
        }

        if (!$category->is_active) {
            abort(403, 'This category is currently not available');
        }

        return view('categories.landing', compact('category'));
    }

    public function categoryProducts(Request $request, $slug)
    {
        // Find the category by slug
        $category = Category::where('slug', $slug)->first();
        
        if (!$category) {
            abort(404, 'Category not found');
        }

        if (!$category->is_active) {
            abort(403, 'This category is currently not available');
        }

        // Base query: approved + active products under this category
        $query = \App\Models\Product::with(['vendor', 'images'])
            ->where('status', 'approved')
            ->where('product_status', 'active')
            ->where('category_id', $category->id);

        // Search
        if ($request->filled('q')) {
            $q = trim($request->input('q'));
            $query->where(function($qq) use ($q) {
                $qq->where('name', 'like', "%{$q}%")
                   ->orWhere('description', 'like', "%{$q}%")
                   ->orWhere('sku', 'like', "%{$q}%");
            });
        }

        // Subcategory filter (multiple)
        $subs = (array) $request->input('sub', []);
        $subs = array_values(array_filter(array_map('intval', $subs)));
        if (!empty($subs)) {
            $query->whereIn('subcategory_id', $subs);
        }

        // Brand filter (vendor ids, multiple)
        $brands = (array) $request->input('brand', []);
        $brands = array_values(array_filter(array_map('intval', $brands)));
        if (!empty($brands)) {
            $query->whereIn('vendor_id', $brands);
        }

        // Price range
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        if ($minPrice !== null && $minPrice !== '') {
            $query->where('price', '>=', (float) $minPrice);
        }
        if ($maxPrice !== null && $maxPrice !== '') {
            $query->where('price', '<=', (float) $maxPrice);
        }

        // Sort
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12)->appends($request->query());

        // Get the miles conversion rate from settings
        $milesConversionRate = \App\Models\Setting::where('key', 'miles_conversion_rate')
            ->where('category', 'rewards')
            ->first();

        // Apply miles calculation based on settings
        $products->each(function($product) use ($milesConversionRate) {
            if ($product->can_have_miles) {
                // Calculate miles based on price and conversion rate
                // Example: If price is 5000 RWF and conversion rate is 1000 RWF = 1 mile
                // Then 5000/1000 = 5 miles
                $conversionRate = $milesConversionRate ? floatval($milesConversionRate->value) : 1000.00;
                $product->miles_reward = round($product->price / $conversionRate);
            } else {
                $product->miles_reward = 0;
            }
        });

        // Sidebar data
        $subcategories = \App\Models\Subcategory::where('category_id', $category->id)->get();
        $vendors = \App\Models\Vendor::whereHas('products', function ($q) use ($category) {
                $q->where('category_id', $category->id)
                  ->where('status', 'approved')
                  ->where('product_status', 'active');
            })
            ->orderBy('business_name')
            ->get(['id', 'business_name']);

        return view('categories.products', [
            'category' => $category,
            'products' => $products,
            'subcategories' => $subcategories,
            'vendors' => $vendors,
            'filters' => [
                'q' => $request->input('q', ''),
                'sub' => $subs,
                'brand' => $brands,
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'sort' => $sort,
            ],
        ]);
    }

    public function subcategory($slug)
    {
        // Find the subcategory by slug
        $subcategory = \App\Models\Subcategory::with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        // Get the parent category
        $category = $subcategory->category;
        
        if (!$category || !$category->is_active) {
            abort(403, 'This category is currently not available');
        }

        // Get active products for this subcategory
        $products = \App\Models\Product::with(['vendor'])
            ->where('status', 'approved')
            ->where('is_active', true)
            ->where('subcategory_id', $subcategory->id)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('categories.subcategory', compact('category', 'subcategory', 'products'));
    }

    public function reels()
    {
        // Check if Night Life category is active
        $category = \App\Models\Category::where('slug', 'nightlife')
            ->orWhere('name', 'Night Life')
            ->first();
        
        if (!$category || !$category->is_active) {
            abort(403, 'Reels feature is currently unavailable. The Night Life category is not active.');
        }

        return view('reels');
    }
}
