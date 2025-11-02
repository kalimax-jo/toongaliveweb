<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\Vendor;
use Illuminate\Http\Request;

class CategoryProductController extends Controller
{
    /**
     * Get products for a specific category with filtering
     */
    public function index(Request $request, $slug)
    {
        // Find the category
        $category = Category::where('slug', $slug)->first();
        
        if (!$category) {
            return response()->json(['error' => 'Category not found'], 404);
        }

        if (!$category->is_active) {
            return response()->json(['error' => 'Category not available'], 403);
        }

        // Base query
        $query = Product::with(['vendor', 'images'])
            ->where('status', 'approved')
            ->where('product_status', 'active')
            ->where('category_id', $category->id);

        // Search filter
        if ($request->filled('q')) {
            $q = trim($request->input('q'));
            $query->where(function($qq) use ($q) {
                $qq->where('name', 'like', "%{$q}%")
                   ->orWhere('description', 'like', "%{$q}%")
                   ->orWhere('sku', 'like', "%{$q}%");
            });
        }

        // Subcategory filter
        $subs = (array) $request->input('sub', []);
        $subs = array_values(array_filter(array_map('intval', $subs)));
        if (!empty($subs)) {
            $query->whereIn('subcategory_id', $subs);
        }

        // Brand filter
        $brands = (array) $request->input('brand', []);
        $brands = array_values(array_filter(array_map('intval', $brands)));
        if (!empty($brands)) {
            $query->whereIn('vendor_id', $brands);
        }

        // Price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }

        // Sorting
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

        // Paginate
        $products = $query->paginate(12)->appends($request->query());

        // Calculate miles rewards
        $milesConversionRate = \App\Models\Setting::where('key', 'miles_conversion_rate')
            ->where('category', 'rewards')
            ->first();

        $products->getCollection()->transform(function($product) use ($milesConversionRate) {
            if ($product->can_have_miles) {
                $conversionRate = $milesConversionRate ? floatval($milesConversionRate->value) : 1000.00;
                $product->miles_reward = round($product->price / $conversionRate);
            } else {
                $product->miles_reward = 0;
            }
            return $product;
        });

        return response()->json([
            'data' => $products->items(),
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'total' => $products->total(),
                'per_page' => $products->perPage()
            ]
        ]);
    }

    /**
     * Add product to cart via API
     */
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::find($request->product_id);
        
        // Get or create cart in session
        $cart = session()->get('cart', []);
        $productId = $request->product_id;

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $request->quantity;
        } else {
            $cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $request->quantity,
                'image' => $product->featured_image_url
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'message' => 'Product added to cart successfully',
            'cart_count' => array_sum(array_column($cart, 'quantity')),
            'cart' => $cart
        ]);
    }
}
