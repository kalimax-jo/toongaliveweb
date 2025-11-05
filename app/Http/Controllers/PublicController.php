<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\CategoryFeaturedProduct;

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

        // Load featured products configured by admin for this category
        $featured = CategoryFeaturedProduct::with(['product'])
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

        // Prefer a category-specific Blade view if it exists
        $slug = strtolower($category->slug);
        $specificViewCandidates = [
            "categories.$slug.landing",
            "categories.$slug.index",
        ];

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

        // For AJAX requests, we'll return JSON with HTML partial
        $isAjax = $request->ajax() || $request->input('ajax') === '1';
        
        // Include products directly under this category OR under its subcategories,
        // and require approved + active storefront where those columns exist.
        $subIds = \App\Models\Subcategory::where('category_id', $category->id)->pluck('id');
        $query = \App\Models\Product::with(['vendor', 'images', 'attributeValues.attribute'])
            ->where(function($q) use ($category, $subIds) {
                $q->where('category_id', $category->id);
                if ($subIds && $subIds->count() > 0) {
                    $q->orWhereIn('subcategory_id', $subIds->all());
                }
            });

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
        $vendors = \App\Models\Vendor::whereHas('products', function ($q) use ($category, $subIds) {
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

        $categoryAttributes = \App\Models\CategoryAttribute::query()
            ->where('category_id', $category->id)
            ->where('is_active', true)
            ->where('is_filterable', true)
            ->orderByRaw('CASE WHEN subcategory_id IS NULL THEN 0 ELSE 1 END')
            ->orderBy('subcategory_id')
            ->orderBy('name')
            ->get();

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

        // Prefer a category-specific "products" view if it exists
        $slugLower = strtolower($category->slug);
        $specificProductsView = "categories.$slugLower.products";
        if (view()->exists($specificProductsView)) {
            return view($specificProductsView, $viewData);
        }

        // Fallback to generic products view
        return view('categories.products', $viewData);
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
