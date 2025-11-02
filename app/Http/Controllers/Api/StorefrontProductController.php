<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StorefrontProductController extends Controller
{
    /**
     * Public product catalog listing for mobile/web clients.
     * Supports filtering and returns a safe, compact payload.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->input('per_page', 20);
        if ($perPage <= 0) { $perPage = 20; }

        $query = Product::query()
            ->with(['vendor:id,business_name', 'category:id,name,slug'])
            ->with(['images' => function ($q) { $q->orderBy('sort_order')->orderBy('id'); }])
            ->whereProductStatus('active');

        // Filters
        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Category (id or slug)
        if ($request->filled('category_id')) {
            $query->where('category_id', (int) $request->input('category_id'));
        } elseif ($request->filled('category_slug')) {
            $slug = (string) $request->input('category_slug');
            $catId = Category::where('slug', $slug)->value('id');
            if ($catId) { $query->where('category_id', $catId); }
        }

        // Vendor
        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', (int) $request->input('vendor_id'));
        }

        // Price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }

        // Featured filter (accepts truthy values)
        if ($request->has('featured')) {
            $val = filter_var($request->input('featured'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($val !== null) {
                $query->where(function ($q) use ($val) {
                    $q->where('featured', $val)->orWhere('is_featured', $val);
                });
            }
        }

        // Sorting
        switch ($request->input('sort')) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'popular':
                $query->orderBy('views_count', 'desc')->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $paginator = $query->paginate($perPage);

        $paginator->getCollection()->transform(function (Product $p) {
            return $this->mapProduct($p, list: true);
        });

        return response()->json($paginator);
    }

    /**
     * Public product detail.
     */
    public function show(int $id): JsonResponse
    {
        $product = Product::query()
            ->where('id', $id)
            ->whereProductStatus('active')
            ->with([
                'vendor:id,business_name',
                'category:id,name,slug',
                'images' => function ($q) { $q->orderBy('sort_order')->orderBy('id'); },
                'attributeValues.option',
            ])
            ->first();

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json($this->mapProduct($product, list: false));
    }

    /**
     * Lightweight search suggestions for typeahead.
     * Returns matching product names and category names.
     */
    public function suggestions(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));
        if ($q === '') {
            return response()->json([
                'query' => $q,
                'products' => [],
                'categories' => [],
            ]);
        }

        $products = Product::query()
            ->whereProductStatus('active')
            ->where('name', 'like', "%{$q}%")
            ->orderBy('views_count', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get(['id', 'name', 'slug', 'price']);

        $categories = Category::query()
            ->where('name', 'like', "%{$q}%")
            ->orderBy('sort_order')
            ->limit(5)
            ->get(['id', 'name', 'slug']);

        return response()->json([
            'query' => $q,
            'products' => $products->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'slug' => $p->slug,
                    'price' => (float) $p->price,
                ];
            }),
            'categories' => $categories,
        ]);
    }

    private function mapProduct(Product $p, bool $list = false): array
    {
        $imageUrl = $p->featured_image_url; // accessor handles absolute vs storage paths

        $images = [];
        foreach ($p->images as $img) {
            $path = $img->path;
            if (!empty($path) && !(str_starts_with($path, 'http://') || str_starts_with($path, 'https://'))) {
                $path = asset('storage/' . ltrim($path, '/'));
            }
            $images[] = [
                'url' => $path,
                'title' => $img->title,
                'alt' => $img->alt,
            ];
        }

        $data = [
            'id' => $p->id,
            'name' => $p->name,
            'slug' => $p->slug,
            'description' => $list ? null : $p->description,
            'price' => (float) $p->price,
            'sale_price' => $p->sale_price !== null ? (float) $p->sale_price : null,
            'currency' => $p->currency->code ?? 'RWF',
            'image_url' => $imageUrl,
            'images' => $list ? [] : $images,
            'vendor' => $p->vendor ? [
                'id' => $p->vendor->id,
                'business_name' => $p->vendor->business_name,
            ] : null,
            'category' => $p->category ? [
                'id' => $p->category->id,
                'name' => $p->category->name,
                'slug' => $p->category->slug,
            ] : null,
            'rating' => $p->rating ?? null,
            'reviews_count' => $p->reviews_count ?? 0,
            'in_stock' => $p->isInStock(),
            // Rewards snapshot
            'can_have_cashback' => (bool) $p->can_have_cashback,
            'cashback_percentage' => $p->cashback_percentage !== null ? (float) $p->cashback_percentage : null,
            'can_have_miles' => (bool) $p->can_have_miles,
            'estimated_earned_miles' => (float) $p->estimated_earned_miles,
        ];

        if (!$list) {
            // Attribute values (flattened map attribute_id => value or option id)
            $attributes = [];
            foreach ($p->attributeValues as $v) {
                $attrId = $v->attribute_id;
                if ($v->attribute_option_id) {
                    if (isset($attributes[$attrId]) && is_array($attributes[$attrId])) {
                        $attributes[$attrId][] = $v->attribute_option_id;
                    } elseif (isset($attributes[$attrId])) {
                        $attributes[$attrId] = [ $attributes[$attrId], $v->attribute_option_id ];
                    } else {
                        $attributes[$attrId] = $v->attribute_option_id;
                    }
                } elseif (!empty($v->value_json)) {
                    $attributes[$attrId] = $v->value_json;
                } else {
                    if (isset($attributes[$attrId])) {
                        if (is_array($attributes[$attrId])) {
                            $attributes[$attrId][] = $v->value;
                        } else {
                            $attributes[$attrId] = [ $attributes[$attrId], $v->value ];
                        }
                    } else {
                        $attributes[$attrId] = $v->value;
                    }
                }
            }
            $data['attributes'] = $attributes;
        }

        return $data;
    }
}
