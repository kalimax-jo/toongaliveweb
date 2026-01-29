<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\CategoryFeaturedProduct;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\Vendor;

class PublicController extends Controller
{
    public function welcome()
    {
        // Get active categories
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // Auto-detect mobile devices and serve appropriate version
        $userAgent = request()->header('User-Agent');
        $isMobile = preg_match('/(android|webos|iphone|ipad|ipod|blackberry|iemobile|opera mini)/i', $userAgent);
        
        // Serve mobile version for actual mobile devices (not just small screens)
        if ($isMobile && !request()->has('force_desktop')) {
            return view('welcome-mobile', compact('categories'));
        }

        // Serve responsive desktop version (works on all screen sizes)
        return view('welcome-new', compact('categories'));
    }

    public function welcomeMobile()
    {
        // Get active categories
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('welcome-mobile', compact('categories'));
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
        $cacheMinutes = 5;
        $slugNormalized = Str::of($slug)->replace(['-','_'], '')->value();
        if ($slugNormalized === 'nightlife') {
            return redirect('/reels');
        }

        // Find the category by slug
        $category = Cache::remember("category_{$slug}", now()->addMinutes($cacheMinutes), function () use ($slug) {
            return Category::where('slug', $slug)->first();
        });
        
        if (!$category) {
            abort(404, 'Category not found');
        }

        if (!$category->is_active) {
            abort(403, 'This category is currently not available');
        }

        // Load featured products configured by admin for this category
        $featured = Cache::remember("category_{$category->id}_featured", now()->addMinutes($cacheMinutes), function () use ($category) {
            return CategoryFeaturedProduct::with(['product'])
                ->where('category_id', $category->id)
                ->where('is_active', true)
                ->where(function ($q) {
                    $now = now();
                    $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
                })
                ->where(function ($q) {
                    $now = now();
                    $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
                })
                ->orderBy('order_index')
                ->get();
        });

        // Prefer a category-specific Blade view if it exists
        $slug = strtolower($category->slug);
        $slugNormalized = Str::of($slug)->replace(['-','_'], '')->value();
        $specificViewCandidates = array_values(array_unique([
            "categories.$slug.landing",
            "categories.$slug.index",
            "categories.$slugNormalized.landing",
            "categories.$slugNormalized.index",
        ]));

        foreach ($specificViewCandidates as $viewName) {
            if (view()->exists($viewName)) {
                return view($viewName, [
                    'category' => $category,
                    'featured' => $featured,
                ]);
            }
        }

        // Fallback to the generic category landing view
        return view('categories.landing', [
            'category' => $category,
            'featured' => $featured,
        ]);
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

        $cacheMinutes = 5;

        // For AJAX requests, we'll return JSON with HTML partial
        $isAjax = $request->ajax() || $request->input('ajax') === '1';
        
        // Include products directly under this category OR under its subcategories,
        // and require approved + active storefront where those columns exist.
        $subcategories = Cache::remember("category_{$category->id}_subcategories", now()->addMinutes($cacheMinutes), function () use ($category) {
            return Subcategory::where('category_id', $category->id)->get();
        });
        $subIds = $subcategories->pluck('id');
        $query = Product::with([
                'vendor:id,business_name',
                'currency:id,code',
                'images',
                'attributeValues.attribute',
                'attributeValues.option',
                'category:id,name,slug',
                'subcategory:id,name,slug',
            ])
            ->where(function($q) use ($category, $subIds) {
                $q->where('category_id', $category->id);
                if ($subIds && $subIds->count() > 0) {
                    $q->orWhereIn('subcategory_id', $subIds->all());
                }
            });

        // Reviews aggregates (avoid hard-crashing if migrations haven't been run yet)
        if (\Illuminate\Support\Facades\Schema::hasTable('product_reviews')) {
            $query
                ->withAvg(['reviews as reviews_avg_rating' => function ($reviewQuery) {
                    $reviewQuery->where('status', 'approved');
                }], 'rating')
                ->withCount(['reviews as approved_reviews_count' => function ($reviewQuery) {
                    $reviewQuery->where('status', 'approved');
                }]);
        } else {
            $query->addSelect([
                'reviews_avg_rating' => \Illuminate\Support\Facades\DB::raw('NULL'),
                'approved_reviews_count' => \Illuminate\Support\Facades\DB::raw('0'),
            ]);
        }

        // Enforce approval status = approved
        if (\Illuminate\Support\Facades\Schema::hasColumn('products', 'status')) {
            $query->where('status', 'approved');
        } elseif (\Illuminate\Support\Facades\Schema::hasColumn('products', 'approval_status')) {
            $query->where('approval_status', 'approved');
        }

        // Enforce storefront status = active
        if (\Illuminate\Support\Facades\Schema::hasColumn('products', 'product_status')) {
            $query->where('product_status', 'active');
        } elseif (\Illuminate\Support\Facades\Schema::hasColumn('products', 'is_active')) {
            $query->where('is_active', true);
        }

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

        // Attribute filters (attr[slug][]=value)
        $attributeFiltersRaw = [];
        foreach ((array) $request->input('attr', []) as $slug => $values) {
            $normalized = array_values(array_filter(array_map(function ($value) {
                if (is_array($value)) {
                    return null;
                }
                $trimmed = trim((string) $value);
                return $trimmed === '' ? null : $trimmed;
            }, (array) $values)));

            if (!empty($normalized)) {
                $attributeFiltersRaw[$slug] = $normalized;
            }
        }

        if (!empty($attributeFiltersRaw)) {
            foreach ($attributeFiltersRaw as $attrSlug => $values) {
                $query->whereHas('attributeValues', function ($attrQuery) use ($attrSlug, $values) {
                    $attrQuery->whereHas('attribute', function ($def) use ($attrSlug) {
                        $def->where('slug', $attrSlug)->where('is_active', true);
                    })->where(function ($valueQuery) use ($values) {
                        $valueQuery->whereIn('value', $values);

                        $numericValues = array_filter($values, fn ($v) => is_numeric($v));
                        if (!empty($numericValues)) {
                            $valueQuery->orWhereIn('attribute_option_id', $numericValues);
                        }

                        $valueQuery->orWhereHas('option', function ($optionQuery) use ($values) {
                            $optionQuery->whereIn('value', $values)
                                ->orWhereIn('label', $values);
                        });
                    });
                });
            }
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

        $products->each(function (Product $product) {
            $resolved = $this->resolveProductImageFromRelations($product);
            if ($resolved) {
                $product->featured_image_url = $resolved;
            }
        });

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
        $vendors = Cache::remember("category_{$category->id}_vendors", now()->addMinutes($cacheMinutes), function () use ($category, $subIds) {
            return Vendor::whereHas('products', function ($q) use ($category, $subIds) {
                    $q->where(function($qq) use ($category, $subIds) {
                        $qq->where('category_id', $category->id);
                        if ($subIds && $subIds->count() > 0) {
                            $qq->orWhereIn('subcategory_id', $subIds->all());
                        }
                    });
                    if (\Illuminate\Support\Facades\Schema::hasColumn('products', 'status')) {
                        $q->where('status', 'approved');
                    } elseif (\Illuminate\Support\Facades\Schema::hasColumn('products', 'approval_status')) {
                        $q->where('approval_status', 'approved');
                    }
                    if (\Illuminate\Support\Facades\Schema::hasColumn('products', 'product_status')) {
                        $q->where('product_status', 'active');
                    } elseif (\Illuminate\Support\Facades\Schema::hasColumn('products', 'is_active')) {
                        $q->where('is_active', true);
                    }
                })
                ->orderBy('business_name')
                ->get(['id', 'business_name']);
        });

        $categoryAttributes = Cache::remember("category_{$category->id}_attributes", now()->addMinutes($cacheMinutes), function () use ($category) {
            return CategoryAttribute::query()
                ->where('category_id', $category->id)
                ->where('is_active', true)
                ->where('is_filterable', true)
                ->orderByRaw('CASE WHEN subcategory_id IS NULL THEN 0 ELSE 1 END')
                ->orderBy('subcategory_id')
                ->orderBy('name')
                ->get();
        });

        $attributeGroups = $categoryAttributes->map(function ($attribute) {
            $options = collect($attribute->options ?? [])->map(function ($option) {
                if (is_string($option)) {
                    return [
                        'label' => $option,
                        'value' => $option,
                        'id' => null,
                    ];
                }

                if (is_array($option)) {
                    $label = $option['label'] ?? ($option['value'] ?? '');
                    $value = $option['value'] ?? $label;

                    return [
                        'label' => $label,
                        'value' => $value,
                        'id' => $option['id'] ?? ($option['value'] ?? null),
                    ];
                }

                $stringValue = (string) $option;

                return [
                    'label' => $stringValue,
                    'value' => $stringValue,
                    'id' => null,
                ];
            })->filter(fn ($opt) => $opt['value'] !== '');

            return [
                'id' => $attribute->id,
                'name' => $attribute->name,
                'slug' => $attribute->slug,
                'input_type' => $attribute->input_type,
                'subcategory_id' => $attribute->subcategory_id,
                'options' => $options->values(),
            ];
        })->filter(fn ($attr) => $attr['options']->isNotEmpty())
          ->groupBy(function ($attr) {
              return $attr['subcategory_id'] ?: 'general';
          });

        $viewData = [
            'category' => $category,
            'products' => $products,
            'subcategories' => $subcategories,
            'vendors' => $vendors,
            'attributeGroups' => $attributeGroups,
            'filters' => [
                'q' => $request->input('q', ''),
                'sub' => $subs,
                'brand' => $brands,
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'sort' => $sort,
                'attributes' => $attributeFiltersRaw,
            ],
        ];

        if ($this->wantsCategoryProductsJson($request)) {
            return $this->categoryProductsJsonResponse(
                $category,
                $products,
                $subcategories,
                $vendors,
                $attributeGroups
            );
        }

        // Prefer a category-specific "products" view if it exists
        $slugLower = strtolower($category->slug);
        $specificProductsView = "categories.$slugLower.products";
        $mobileSpecificView = "categories.$slugLower.products-mobile";
        $genericMobileView = 'categories.products-mobile';

        if ($this->shouldUseMobileCategoryView($request)) {
            if (view()->exists($mobileSpecificView)) {
                return view($mobileSpecificView, $viewData);
            }

            if (view()->exists($genericMobileView)) {
                return view($genericMobileView, $viewData);
            }
        }

        if (view()->exists($specificProductsView)) {
            return view($specificProductsView, $viewData);
        }

        // Fallback to generic products view
        return view('categories.products', $viewData);
    }

    protected function wantsCategoryProductsJson(Request $request): bool
    {
        return $request->ajax()
            || $request->input('ajax') === '1'
            || $request->wantsJson()
            || $request->expectsJson();
    }

    protected function categoryProductsJsonResponse(
        Category $category,
        $products,
        Collection $subcategories,
        Collection $vendors,
        Collection $attributeGroups
    ) {
        $data = $products->getCollection()
            ->map(function (Product $product) {
                return $this->mapCategoryProductForJson($product);
            })
            ->values();

        $attributeFilters = $attributeGroups->map(function (Collection $group) {
            return $group->values()->all();
        })->toArray();

        $filters = [
            'subcategories' => $subcategories->map(function ($subcategory) {
                return [
                    'id' => $subcategory->id,
                    'name' => $subcategory->name,
                    'slug' => $subcategory->slug,
                ];
            })->values()->all(),
            'brands' => $vendors->map(function ($vendor) {
                return [
                    'id' => $vendor->id,
                    'business_name' => $vendor->business_name,
                ];
            })->values()->all(),
            'attributes' => $attributeFilters,
        ];

        return response()->json([
            'data' => $data,
            'links' => [
                'first' => $products->url(1),
                'prev' => $products->previousPageUrl(),
                'next' => $products->nextPageUrl(),
                'last' => $products->url($products->lastPage()),
            ],
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
                'category' => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                ],
            ],
            'filters' => $filters,
        ]);
    }

    protected function mapCategoryProductForJson(Product $product): array
    {
        $attributeValues = $product->attributeValues->map(function ($value) {
            $entry = [
                'attribute_id' => $value->attribute_id,
                'attribute_slug' => $value->attribute->slug ?? null,
                'attribute_name' => $value->attribute->name ?? null,
                'option_id' => $value->attribute_option_id,
                'option_label' => $value->option?->label,
                'option_value' => $value->option?->value,
            ];

            if ($value->value !== null) {
                $entry['value'] = $value->value;
            } elseif ($value->value_json !== null) {
                $entry['value'] = $value->value_json;
            }

            return $entry;
        })->values()->all();

        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'description' => $product->description,
            'price' => $product->price !== null ? (float) $product->price : null,
            'sale_price' => $product->sale_price !== null ? (float) $product->sale_price : null,
            'currency_code' => $product->currency?->code ?? 'RWF',
            'featured_image_url' => $product->featured_image_url ?: $this->resolveProductImageFromRelations($product),
            'image' => $product->featured_image_url ?: $this->resolveProductImageFromRelations($product),
            'vendor_name' => $product->vendor?->business_name,
            'vendor_id' => $product->vendor_id,
            'category_id' => $product->category_id,
            'category_name' => $product->category_name,
            'subcategory_id' => $product->subcategory_id,
            'status' => $product->status,
            'product_status' => $product->product_status,
            'approval_status' => $product->approval_status,
            'is_active' => $product->is_active ?? null,
            'stock_quantity' => $product->stock_quantity ?? $product->quantity,
            'can_have_miles' => (bool) $product->can_have_miles,
            'miles_reward' => $product->miles_reward !== null ? (float) $product->miles_reward : null,
            'can_have_cashback' => (bool) $product->can_have_cashback,
            'cashback_percentage' => $product->cashback_percentage !== null ? (float) $product->cashback_percentage : null,
            'attribute_values' => $attributeValues,
        ];
    }

    protected function resolveProductImageFromRelations(Product $product): ?string
    {
        $image = $product->images()->orderBy('sort_order')->orderBy('id')->first();
        $path = $product->featured_image
            ?? ($image?->path ?? null)
            ?? ($image?->url ?? null)
            ?? null;

        if (!$path) {
            return null;
        }

        if (preg_match('/^https?:\/\//i', $path)) {
            return $path;
        }

        $path = ltrim($path, '/');
        if (Str::startsWith($path, 'public/')) {
            $path = Str::after($path, 'public/');
        }
        if (Str::startsWith($path, 'storage/')) {
            return '/' . $path;
        }
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
            return \Illuminate\Support\Facades\Storage::url($path);
        }

        return '/' . $path;
    }

    /**
     * JSON-first variant for mobile/API clients.
     */
    public function categoryProductsJson(Request $request, $slug)
    {
        $jsonRequest = (clone $request)->merge(['ajax' => '1']);
        return $this->categoryProducts($jsonRequest, $slug);
    }

    protected function shouldUseMobileCategoryView(Request $request): bool
    {
        if ($request->query('force_desktop') === '1') {
            return false;
        }

        if ($request->query('force_mobile') === '1') {
            return true;
        }

        $secChMobile = $request->header('sec-ch-ua-mobile');
        if ($secChMobile && stripos($secChMobile, '?1') !== false) {
            return true;
        }

        $clientHints = $request->header('sec-ch-ua-platform');
        if ($clientHints && Str::contains(strtolower($clientHints), ['android', 'ios'])) {
            return true;
        }

        if (Str::contains(strtolower((string) $request->header('x-device', '')), 'mobile')) {
            return true;
        }

        $userAgent = $request->userAgent();
        if (!$userAgent) {
            return false;
        }

        return (bool) preg_match('/Android|BlackBerry|iPhone|iPad|iPod|IEMobile|Opera Mini|Mobile|webOS|Windows Phone/i', $userAgent);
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

        // Detect if the user is on mobile device
        $isMobile = $this->isMobileDevice();
        
        // Get all categories for the drawer menu
        $categories = \App\Models\Category::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        // Return mobile-specific template for mobile devices
        if ($isMobile) {
            return view('reels-mobile', compact('categories'));
        }

        // Return desktop template for larger screens
        return view('reels');
    }

    /**
     * Detect if the user is on a mobile device
     */
    private function isMobileDevice()
    {
        $userAgent = request()->header('User-Agent', '');
        
        // Check for common mobile device patterns
        $mobileKeywords = [
            'Mobile', 'Android', 'iPhone', 'iPad', 'iPod', 
            'BlackBerry', 'IEMobile', 'Opera Mini', 'webOS'
        ];
        
        foreach ($mobileKeywords as $keyword) {
            if (stripos($userAgent, $keyword) !== false) {
                return true;
            }
        }
        
        return false;
    }
}
