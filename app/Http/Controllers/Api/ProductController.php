<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Vendor;
use App\Models\AttributeOption;
use App\Models\ProductAttributeValue;
use App\Models\CategoryAttribute;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        \Log::info('API Request to get products', ['request' => $request->all()]);
        
        try {
            // Eager-load images so we can provide a thumbnail for the admin listing
            $query = Product::with(['category', 'vendor', 'images']);
            
            \Log::info('Initial query created');
            
            // Apply filters
            // Ensure admin category landing can request only products that are approved AND storefront-active
            $storefrontReady = (bool) $request->boolean('storefront_ready', false);
            if ($storefrontReady) {
                try {
                    if (\Illuminate\Support\Facades\Schema::hasColumn('products', 'status')) {
                        $query->where('status', 'approved');
                    } elseif (\Illuminate\Support\Facades\Schema::hasColumn('products', 'approval_status')) {
                        $query->where('approval_status', 'approved');
                    }
                    if (\Illuminate\Support\Facades\Schema::hasColumn('products', 'product_status')) {
                        $query->where('product_status', 'active');
                    } elseif (\Illuminate\Support\Facades\Schema::hasColumn('products', 'is_active')) {
                        $query->where('is_active', true);
                    }
                } catch (\Throwable $e) { /* ignore schema errors */ }
            }
            if ($request->status && $request->status !== 'all') {
                // Use product status abstraction to handle different DB schemas
                \Log::info('Applying status filter (logical)', ['status' => $request->status]);
                $query->whereProductStatus($request->status);
            }
            
            if ($request->category) {
                \Log::info('Applying category filter', ['category_id' => $request->category]);
                $query->where('category_id', $request->category);
            }
            
            if ($request->vendor) {
                \Log::info('Applying vendor filter', ['vendor_id' => $request->vendor]);
                $query->where('vendor_id', $request->vendor);
            }
            
            if ($request->search) {
                $search = $request->search;
                \Log::info('Applying search filter', ['search' => $search]);
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%");
                });
            }
            
            // Debug query
            $sqlQuery = $query->toSql();
            $bindings = $query->getBindings();
            \Log::info('Final SQL query', ['sql' => $sqlQuery, 'bindings' => $bindings]);
            
            // Count total records before pagination
            $totalCount = $query->count();
            \Log::info('Total records before pagination', ['count' => $totalCount]);
            
            // Get paginated results (respect per_page param)
            $perPage = (int) ($request->input('per_page', 20));
            if ($perPage <= 0) { $perPage = 20; }
            $products = $query->orderBy('created_at', 'desc')->paginate($perPage);

            $defaultCommissionRate = (float) Setting::get('default_commission_rate', 0);
            $defaultCashbackPercentage = (float) Setting::get(
                'default_cashback_percentage',
                Setting::get('cashback_percentage', 0)
            );

            // Ensure each returned product has a featured_image value and computed reward fields for the admin list
            try {
                $products->getCollection()->transform(function ($product) use ($defaultCommissionRate, $defaultCashbackPercentage) {
                    // Use safe lookups: prefer featured_image, otherwise use the first image path if available
                    $set = !empty($product->featured_image) ? $product->featured_image : null;

                    if (empty($set)) {
                        // data_get works safely whether images is null, array, or a Collection
                        $firstPath = data_get($product, 'images.0.path');
                        if (!empty($firstPath)) {
                            $set = $firstPath;
                        }
                    }

                    if (!empty($set)) {
                        if (Str::startsWith($set, ['http://', 'https://'])) {
                            $product->featured_image = $set;
                        } else {
                            $product->featured_image = ltrim($set, '/');
                        }
                    }

                    // Compute effective commission rate with sensible fallbacks
                    $commissionSource = 'default';
                    $effectiveCommission = $defaultCommissionRate;

                    if ($product->commission_rate !== null) {
                        $effectiveCommission = (float) $product->commission_rate;
                        $commissionSource = 'product';
                    } elseif ($product->vendor && $product->vendor->commission_rate !== null) {
                        $effectiveCommission = (float) $product->vendor->commission_rate;
                        $commissionSource = 'vendor';
                    }

                    $product->effective_commission_rate = $effectiveCommission;
                    $product->commission_source = $commissionSource;

                    // Compute cashback flags/percentage
                    $cashbackEnabled = (bool) $product->can_have_cashback;
                    $effectiveCashback = 0.0;

                    if ($cashbackEnabled) {
                        $calculated = $product->cashback_percentage !== null
                            ? (float) $product->cashback_percentage
                            : $defaultCashbackPercentage;

                        if ($calculated > 0) {
                            $effectiveCashback = $calculated;
                        } else {
                            $cashbackEnabled = false;
                        }
                    }

                    $product->cashback_enabled = $cashbackEnabled;
                    $product->effective_cashback_percentage = $cashbackEnabled ? $effectiveCashback : 0.0;
                    $product->miles_enabled = (bool) $product->can_have_miles;

                    return $product;
                });
            } catch (\Throwable $e) {
                \Log::error('Error while transforming products for featured_image fallback', [
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                // leave products as-is if transform fails
            }
            
            \Log::info('Products retrieved', [
                'total' => $products->total(),
                'per_page' => $products->perPage(),
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'count' => count($products->items())
            ]);
            
            return response()->json($products);
            
        } catch (\Exception $e) {
            \Log::error('Error in ProductController@index', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => 'Failed to retrieve products',
                'message' => $e->getMessage(),
                'debug' => config('app.debug') ? $e->getTraceAsString() : null
            ], 500);
        }
    }
    
    /**
     * Display the specified product.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // Eager-load related data including attribute values so the admin edit
        // page can pre-populate attribute inputs.
        $product = Product::with([
            'category',
            'subcategory',
            'vendor',
            'images',
            'attributeValues.attribute',
            'attributeValues.option'
        ])->findOrFail($id);

        // Ensure the response explicitly includes canonical reward flags/values so
        // frontend edit form always receives them regardless of schema.
        $arr = $product->toArray();
        $arr['subcategory_name'] = $product->subcategory ? $product->subcategory->name : null;
        $arr['can_have_miles'] = (bool) $product->can_have_miles;
        $arr['can_have_cashback'] = (bool) $product->can_have_cashback;
        $arr['cashback_percentage'] = $product->cashback_percentage;

        // Compute financial summary for UI (commission/vendor shares, cashback, miles)
        try {
            $price = (float) ($product->price ?? 0.0);

            // Commission / revenue share
            $defaultCommissionRate = (float) Setting::get('default_commission_rate', 0);
            $effectiveCommission = $defaultCommissionRate;
            $commissionSource = 'default';

            if ($product->commission_rate !== null) {
                $effectiveCommission = (float) $product->commission_rate;
                $commissionSource = 'product';
            } elseif ($product->vendor && $product->vendor->commission_rate !== null) {
                $effectiveCommission = (float) $product->vendor->commission_rate;
                $commissionSource = 'vendor';
            }

            if ($effectiveCommission < 0) {
                $effectiveCommission = 0.0;
            }

            $platformShareValue = round($price * $effectiveCommission / 100, 2);
            $vendorShareRate = max(0.0, 100.0 - $effectiveCommission);
            $vendorShareValue = round($price * $vendorShareRate / 100, 2);

            // Cashback
            $cashbackEnabled = (bool) $product->can_have_cashback;
            $defaultCashbackPercentage = (float) Setting::get(
                'default_cashback_percentage',
                Setting::get('cashback_percentage', 0)
            );
            $cashbackPercentage = 0.0;
            $cashbackSource = 'default';

            if ($cashbackEnabled) {
                if ($product->cashback_percentage !== null) {
                    $cashbackPercentage = (float) $product->cashback_percentage;
                    $cashbackSource = 'product';
                } else {
                    $cashbackPercentage = $defaultCashbackPercentage;
                }

                if ($cashbackPercentage <= 0) {
                    $cashbackEnabled = false;
                    $cashbackPercentage = 0.0;
                }
            }

            $cashbackValue = $cashbackEnabled ? round($price * $cashbackPercentage / 100, 2) : 0.0;

            // Miles
            $milesEnabled = (bool) $product->can_have_miles;
            $milesRateSetting = Setting::get('miles_conversion_rate', null);
            if (empty($milesRateSetting)) {
                $milesRateSetting = Setting::get('miles_to_currency_rate', null);
            }
            $milesRate = (float) ($milesRateSetting ?? 0.0);
            $calculatedMiles = $milesEnabled ? Product::calculateMilesForPrice($price) : 0.0;

            $arr['financial_breakdown'] = [
                'price' => $price,
                'commission_rate' => $effectiveCommission,
                'commission_source' => $commissionSource,
                'platform_share_rate' => $effectiveCommission,
                'platform_share_value' => $platformShareValue,
                'vendor_share_rate' => $vendorShareRate,
                'vendor_share_value' => $vendorShareValue,
            ];

            $arr['cashback_breakdown'] = [
                'enabled' => $cashbackEnabled,
                'percentage' => $cashbackEnabled ? $cashbackPercentage : 0.0,
                'value' => $cashbackValue,
                'source' => $cashbackEnabled ? $cashbackSource : null,
                'default_percentage' => $defaultCashbackPercentage,
            ];

            $arr['miles_breakdown'] = [
                'enabled' => $milesEnabled,
                'rate' => $milesRate,
                'calculated_miles' => $milesEnabled ? $calculatedMiles : 0.0,
            ];
        } catch (\Throwable $e) {
            \Log::warning('Failed computing product financial summary', [
                'product_id' => $product->id,
                'error' => $e->getMessage(),
            ]);
        }

        // Provide attribute values in two convenient shapes:
        // - product_attribute_values: raw array of records (attribute_id, value, option, etc.)
        // - attribute_values: a JSON object mapping attribute_id => value (or array for multiselect)
        try {
            $raw = $product->attributeValues->map(function ($v) {
                return [
                    'id' => $v->id,
                    'attribute_id' => $v->attribute_id,
                    'attribute_option_id' => $v->attribute_option_id,
                    'value' => $v->value,
                    'value_json' => $v->value_json,
                    'attribute' => $v->attribute ? $v->attribute->toArray() : null,
                    'option' => $v->option ? $v->option->toArray() : null,
                ];
            })->toArray();

            $map = [];
            $summaryAccumulator = [];
            foreach ($product->attributeValues as $v) {
                $attrId = $v->attribute_id;
                $attrName = optional($v->attribute)->name ?? "Attribute {$attrId}";
                if (!isset($summaryAccumulator[$attrId])) {
                    $summaryAccumulator[$attrId] = [
                        'id' => $attrId,
                        'name' => $attrName,
                        'values' => [],
                    ];
                }
                $summaryEntry = &$summaryAccumulator[$attrId];

                // If option id present, prefer option id for select types
                if ($v->attribute_option_id) {
                    // For multiselect, accumulate into array
                    if (isset($map[$attrId]) && is_array($map[$attrId])) {
                        $map[$attrId][] = $v->attribute_option_id;
                    } elseif (isset($map[$attrId])) {
                        $map[$attrId] = [$map[$attrId], $v->attribute_option_id];
                    } else {
                        $map[$attrId] = $v->attribute_option_id;
                    }
                    continue;
                }

                // If value_json present, use it (likely multiselect arbitrary values)
                if (!empty($v->value_json)) {
                    $map[$attrId] = $v->value_json;
                    $decoded = $v->value_json;
                    if (is_string($decoded)) {
                        $jsonDecoded = json_decode($decoded, true);
                        $decoded = json_last_error() === JSON_ERROR_NONE ? $jsonDecoded : $decoded;
                    }
                    if (is_array($decoded)) {
                        foreach ($decoded as $val) {
                            $valStr = trim((string) $val);
                            if ($valStr !== '' && !in_array($valStr, $summaryEntry['values'], true)) {
                                $summaryEntry['values'][] = $valStr;
                            }
                        }
                    } else {
                        $valStr = trim((string) $decoded);
                        if ($valStr !== '' && !in_array($valStr, $summaryEntry['values'], true)) {
                            $summaryEntry['values'][] = $valStr;
                        }
                    }
                    continue;
                }

                // Fallback to scalar value
                if (isset($map[$attrId])) {
                    // If previously set (shouldn't happen often), convert to array
                    if (is_array($map[$attrId])) {
                        $map[$attrId][] = $v->value;
                    } else {
                        $map[$attrId] = [$map[$attrId], $v->value];
                    }
                } else {
                    $map[$attrId] = $v->value;
                }

                $displayValue = $v->value;
                if ($displayValue === null && $v->option && $v->option->label) {
                    $displayValue = $v->option->label;
                }
                $displayValue = trim((string) $displayValue);
                if ($displayValue !== '' && !in_array($displayValue, $summaryEntry['values'], true)) {
                    $summaryEntry['values'][] = $displayValue;
                }
            }

            $arr['product_attribute_values'] = $raw;
            $arr['attribute_values'] = $map;
            $arr['attribute_summary'] = collect($summaryAccumulator)
                ->map(function ($entry) {
                    $entry['value'] = implode(', ', $entry['values']);
                    unset($entry['values']);
                    return $entry;
                })
                ->filter(fn ($entry) => $entry['value'] !== '')
                ->values()
                ->toArray();
        } catch (\Throwable $e) {
            // If anything goes wrong building maps, still return product with raw relations
            \Log::error('Failed to build attribute values map for product show', ['id' => $id, 'error' => $e->getMessage()]);
            $arr['product_attribute_values'] = $product->attributeValues->toArray();
            $arr['attribute_values'] = [];
            $arr['attribute_summary'] = [];
        }

        return response()->json($arr);
    }
    
    /**
     * Store a newly created product in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(\App\Http\Requests\ProductSaveRequest $request)
    {
        // Outer try/catch to log any unexpected server errors and return JSON 500
        try {
            // Log the incoming non-file request payload for debugging validation issues
            try {
                \Log::info('ProductController@store called', [
                    'payload' => $request->except(['image_files', 'new_images', 'image_urls', 'image_files[]', 'image_urls[]']),
                    'files_count' => count($request->files->all())
                ]);
            } catch (\Exception $e) {
                // ignore minor logging failures
            }

            // Normalize common boolean flags submitted as '1'/'0' strings
            $normalized = $request->all();
            foreach (['featured', 'cashback_enabled', 'miles_enabled'] as $boolKey) {
                if (isset($normalized[$boolKey])) {
                    if ($normalized[$boolKey] === '1' || $normalized[$boolKey] === 1 || $normalized[$boolKey] === true) {
                        $request->merge([$boolKey => true]);
                    } elseif ($normalized[$boolKey] === '0' || $normalized[$boolKey] === 0 || $normalized[$boolKey] === false) {
                        $request->merge([$boolKey => false]);
                    }
                }
            }

            // Default omitted checkbox-backed boolean fields to false (they are omitted when unchecked)
            foreach (['featured', 'cashback_enabled', 'can_have_cashback', 'miles_enabled', 'can_have_miles'] as $boolDefault) {
                if (!$request->has($boolDefault)) {
                    $request->merge([$boolDefault => false]);
                }
            }

            // Normalize SKU input
            if ($request->has('sku')) {
                $sku = trim((string) $request->input('sku'));
                $request->merge(['sku' => $sku === '' ? null : $sku]);
            }

            // Ensure numeric strings are accepted for these fields
            foreach (['commission_rate', 'cashback_percentage', 'price', 'sale_price', 'quantity'] as $numKey) {
                if ($request->has($numKey) && $request->input($numKey) !== null && $request->input($numKey) !== '') {
                    // keep as-is; Laravel numeric validation handles string numbers
                }
            }

            // Pre-generate a unique slug so the unique rule can pass during validation
            try {
                $incomingSlug = (string) ($request->input('slug') ?? '');
                $base = trim($incomingSlug) === '' ? \Str::slug((string) ($request->input('name') ?? '')) : \Str::slug($incomingSlug);
                if ($base === '') { $base = 'product'; }
                $slug = $base;
                $suffix = 2;
                while (\DB::table('products')->where('slug', $slug)->exists()) {
                    $slug = $base . '-' . $suffix;
                    $suffix++;
                    if ($suffix > 1000) break; // safety guard
                }
                $request->merge(['slug' => $slug]);
            } catch (\Throwable $e) {
                // ignore and let validation continue
            }

            // Use FormRequest validation
            $validated = $request->validated();
        
            // Delegate mapping/filtering to the model
            $toSave = Product::filterAttributesForSave($validated);

            // Create product
            $product = Product::create($toSave);

            // If the incoming data didn't set subcategory_id but attribute_values are present,
            // try to infer the subcategory from the first attribute's subcategory.
            if (empty($toSave['subcategory_id'])) {
                try {
                    $firstAttrId = null;
                    if (!empty($attributeValues) && is_array($attributeValues)) {
                        reset($attributeValues);
                        $firstAttrId = key($attributeValues);
                    }

                    if ($firstAttrId) {
                        $attr = CategoryAttribute::find($firstAttrId);
                        if ($attr && isset($attr->subcategory_id)) {
                            $product->subcategory_id = $attr->subcategory_id;
                            $product->save();
                        }
                    }
                } catch (\Throwable $e) {
                    // ignore inference failures
                }
            }
            // Persist attribute values if provided. Frontend sends attribute_values as a JSON string
            // in FormData. Normalize and persist into product_attribute_values table.
            $attributeValuesRaw = $request->input('attribute_values');
            $attributeValues = [];
            if (is_string($attributeValuesRaw)) {
                $decoded = json_decode($attributeValuesRaw, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $attributeValues = $decoded;
                }
            } elseif (is_array($attributeValuesRaw)) {
                $attributeValues = $attributeValuesRaw;
            }

            if (!empty($attributeValues) && is_array($attributeValues)) {
                // Use a transaction to avoid partial writes for attributes
                DB::transaction(function () use ($attributeValues, $product) {
                    $pavColumns = \Schema::getColumnListing('product_attribute_values');
                    $hasValueJson = in_array('value_json', $pavColumns);
                    foreach ($attributeValues as $attrId => $val) {
                        // Ensure attribute definition exists in the new table
                        $attribute = CategoryAttribute::find($attrId);
                        if (!$attribute) continue;

                        // Clear any existing values for this attribute/product (safe on create)
                        ProductAttributeValue::where('product_id', $product->id)
                            ->where('attribute_id', $attrId)
                            ->delete();

                        // If the value is an array, treat as multiselect or multiple values
                        if (is_array($val)) {
                            // If array items look like option IDs, create one row per option id
                            $allNumeric = true;
                            foreach ($val as $item) {
                                if (!is_numeric($item)) { $allNumeric = false; break; }
                            }

                            if ($allNumeric) {
                                foreach ($val as $optionId) {
                                    $opt = AttributeOption::find($optionId);
                                    if ($opt) {
                                        $data = [
                                            'product_id' => $product->id,
                                            'attribute_id' => $attrId,
                                            'attribute_option_id' => $optionId,
                                            'value' => null,
                                        ];
                                        if ($hasValueJson) { $data['value_json'] = null; }
                                        ProductAttributeValue::create($data);
                                    }
                                }
                            } else {
                                // Store arbitrary array in JSON column when present, otherwise stringified into value
                                $data = [
                                    'product_id' => $product->id,
                                    'attribute_id' => $attrId,
                                    'attribute_option_id' => null,
                                ];
                                if ($hasValueJson) {
                                    $data['value'] = null;
                                    $data['value_json'] = $val;
                                } else {
                                    $data['value'] = json_encode($val);
                                }
                                ProductAttributeValue::create($data);
                            }
                        } else {
                            // Scalar value
                            if (is_numeric($val)) {
                                // If it matches an option id, store as attribute_option_id
                                $opt = AttributeOption::find($val);
                                if ($opt) {
                                    $data = [
                                        'product_id' => $product->id,
                                        'attribute_id' => $attrId,
                                        'attribute_option_id' => $opt->id,
                                        'value' => null,
                                    ];
                                    if ($hasValueJson) { $data['value_json'] = null; }
                                    ProductAttributeValue::create($data);
                                    continue;
                                }
                            }

                            // Otherwise store as plain string value
                            $data = [
                                'product_id' => $product->id,
                                'attribute_id' => $attrId,
                                'attribute_option_id' => null,
                                'value' => is_null($val) ? null : (string) $val,
                            ];
                            if ($hasValueJson) { $data['value_json'] = null; }
                            ProductAttributeValue::create($data);
                        }
                    }
                });
            }
        
        $storedImagePath = null;
        $storedImageExternal = false;

        // Handle image files upload (single image only)
        if ($request->hasFile('image_files')) {
            $files = $request->file('image_files');
            if ($files instanceof \Illuminate\Http\UploadedFile) {
                $files = [$files];
            }
            if (is_array($files) && count($files) > 0) {
                $imageFile = $files[0];
                $storedImagePath = $imageFile->store('products/' . $product->id, 'public');
                $storedImageExternal = false;
            }
        }
        
        // Handle image URLs. When FormData is used the client appends keys like
        // image_urls[] which PHP/Laravel will normalize to an array under
        // $request->input('image_urls'). However some clients or proxies may
        // submit keys differently; normalize both shapes into a PHP array.
        $imageUrlsInput = $request->input('image_urls');
        if (empty($imageUrlsInput) && $request->has('image_urls[]')) {
            $imageUrlsInput = $request->input('image_urls[]');
        }
        if (!$storedImagePath && !empty($imageUrlsInput)) {
            $imageUrls = is_array($imageUrlsInput) ? $imageUrlsInput : [$imageUrlsInput];
            foreach ($imageUrls as $imageUrl) {
                if (!is_string($imageUrl)) continue;
                if (filter_var($imageUrl, FILTER_VALIDATE_URL)) {
                    $storedImagePath = $imageUrl;
                    $storedImageExternal = true;
                    break;
                }
            }
        }

        if ($storedImagePath) {
            $product->images()->create([
                'path' => $storedImagePath,
                'title' => $product->name . ($storedImageExternal ? ' - URL Image' : ' - ' . now()->format('Y-m-d H:i:s')),
                'alt' => $product->name,
                'is_external' => $storedImageExternal
            ]);
            $product->update(['featured_image' => $storedImagePath]);
        }
        
            // For created product try to compute a small debug snapshot
            $debug = ['created' => $product->fresh(['images', 'category', 'vendor'])->toArray()];
            return response()->json([
                'message' => 'Product created successfully',
                'product' => $product->fresh(['images', 'category', 'vendor']),
                'debug' => $debug
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $ve) {
            // Let validation exceptions bubble as 422 (already logged above)
            throw $ve;
        } catch (\Exception $e) {
            // Log unexpected exceptions with request data to assist debugging
            \Log::error('Unexpected error in ProductController@store', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'input' => $request->except(['image_files', 'new_images', 'image_urls', 'image_files[]', 'image_urls[]']),
                'files_count' => count($request->files->all())
            ]);

            return response()->json([
                'message' => 'Server error while creating product',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified product in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    /**
     * Add image URLs to a product
     */
    public function addImages(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $request->validate([
            'image_urls' => 'required|array',
            'image_urls.*' => 'required|url'
        ]);

        $urls = $request->input('image_urls');
        $firstUrl = null;
        foreach ($urls as $url) {
            if (is_string($url) && filter_var($url, FILTER_VALIDATE_URL)) {
                $firstUrl = $url;
                break;
            }
        }

        if ($firstUrl) {
            $existingImages = $product->images()->get();
            foreach ($existingImages as $image) {
                if (empty($image->is_external) && Storage::disk('public')->exists($image->path)) {
                    Storage::disk('public')->delete($image->path);
                }
                $image->delete();
            }
            if (!empty($product->featured_image) && Storage::disk('public')->exists($product->featured_image)) {
                Storage::disk('public')->delete($product->featured_image);
            }

            $product->images()->create([
                'path' => $firstUrl,
                'is_external' => true
            ]);
            $product->update(['featured_image' => $firstUrl]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Images added successfully'
        ]);
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Some checkboxes (multipart/form-data) are omitted when unchecked.
        // Default these boolean flags to false when not present so an unchecked box is saved as false.
        foreach (['featured', 'cashback_enabled', 'can_have_cashback', 'miles_enabled', 'can_have_miles'] as $boolDefault) {
            if (!$request->has($boolDefault)) {
                $request->merge([$boolDefault => false]);
            }
        }

        // Normalize boolean-like flags sent as '1'/'0' from the frontend (multipart/form-data)
        foreach (['featured', 'cashback_enabled', 'miles_enabled'] as $boolKey) {
            if ($request->has($boolKey)) {
                $val = $request->input($boolKey);
                if ($val === '1' || $val === 1 || $val === true) {
                    $request->merge([$boolKey => true]);
                } elseif ($val === '0' || $val === 0 || $val === false) {
                    $request->merge([$boolKey => false]);
                }
            }
        }

        if ($request->has('sku')) {
            $sku = trim((string) $request->input('sku'));
            $request->merge(['sku' => $sku === '' ? null : $sku]);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug,' . $id,
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'status' => 'nullable|string|in:pending,approved,rejected',
            'quantity' => 'required|integer|min:0',
            'featured' => 'boolean',
            'sku' => 'nullable|string|max:255|unique:products,sku,' . $id,
            // Reward/commission fields added so they are present in $validated and passed to filterAttributesForSave
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'cashback_enabled' => 'nullable|boolean',
            'can_have_cashback' => 'nullable|boolean',
            'cashback_percentage' => 'nullable|numeric|min:0|max:100',
            'miles_enabled' => 'nullable|boolean',
            'can_have_miles' => 'nullable|boolean',
            // Note: per-product numeric miles are not persisted; only enabled flag is used
            'new_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'exists:product_images,id',
            'image_urls.*' => 'nullable|url',
        ]);
        
        // Handle slug
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        // Filter/mapping before update
        $toUpdate = Product::filterAttributesForSave($validated);

        // capture before/after for debug
        $before = $product->toArray();
        $product->update($toUpdate);
        $product->refresh();
        $after = $product->toArray();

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
            if (is_bool($b)) $b = $b ? '1' : '0';
            if (is_bool($a)) $a = $a ? '1' : '0';
            if ($b !== $a) {
                $diffs[$k] = ['before' => $b, 'after' => $a];
            }
        }
        $incomingFiles = $request->file('new_images');
        $incomingUrlsInput = $request->input('image_urls');
        $hasIncomingFiles = $incomingFiles && (is_array($incomingFiles) ? count($incomingFiles) > 0 : true);
        $hasIncomingUrls = is_array($incomingUrlsInput) ? count(array_filter($incomingUrlsInput)) > 0 : !empty($incomingUrlsInput);
        $hasIncomingImages = $hasIncomingFiles || $hasIncomingUrls;

        if ($hasIncomingImages) {
            $existingImages = $product->images()->get();
            foreach ($existingImages as $image) {
                if (empty($image->is_external) && Storage::disk('public')->exists($image->path)) {
                    Storage::disk('public')->delete($image->path);
                }
                $image->delete();
            }
            if (!empty($product->featured_image) && Storage::disk('public')->exists($product->featured_image)) {
                Storage::disk('public')->delete($product->featured_image);
            }
            $product->update(['featured_image' => null]);
        } elseif ($request->has('delete_images')) {
            $imagesToDelete = $request->delete_images;
            if (is_array($imagesToDelete)) {
                foreach ($imagesToDelete as $imageId) {
                    $image = $product->images()->find($imageId);
                    if ($image) {
                        if (empty($image->is_external) && Storage::disk('public')->exists($image->path)) {
                            Storage::disk('public')->delete($image->path);
                        }
                        $image->delete();
                    }
                }
            }
        }

        $storedImagePath = null;
        $storedImageExternal = false;

        // Handle new images (single image only)
        if ($request->hasFile('new_images')) {
            $files = $request->file('new_images');
            if ($files instanceof \Illuminate\Http\UploadedFile) {
                $files = [$files];
            }
            if (is_array($files) && count($files) > 0) {
                $imageFile = $files[0];
                $storedImagePath = $imageFile->store('products/' . $product->id, 'public');
                $storedImageExternal = false;
            }
        }
        
        // Handle image URLs (single URL only)
        if (!$storedImagePath) {
            $imageUrlsInput = $request->input('image_urls');
            if (!empty($imageUrlsInput)) {
                $imageUrls = is_array($imageUrlsInput) ? $imageUrlsInput : [$imageUrlsInput];
                foreach ($imageUrls as $imageUrl) {
                    if (is_string($imageUrl) && filter_var($imageUrl, FILTER_VALIDATE_URL)) {
                        $storedImagePath = $imageUrl;
                        $storedImageExternal = true;
                        break;
                    }
                }
            }
        }

        if ($storedImagePath) {
            $product->images()->create([
                'path' => $storedImagePath,
                'title' => $product->name . ($storedImageExternal ? ' - URL Image' : ' - ' . now()->format('Y-m-d H:i:s')),
                'alt' => $product->name,
                'is_external' => $storedImageExternal
            ]);
            $product->update(['featured_image' => $storedImagePath]);
        }

        // Persist attribute values if provided on update. Frontend sends attribute_values as a JSON string
        // in FormData. Normalize and persist into product_attribute_values table similarly to store().
        $attributeValuesRaw = $request->input('attribute_values');
        $attributeValues = [];
        if (is_string($attributeValuesRaw)) {
            $decoded = json_decode($attributeValuesRaw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $attributeValues = $decoded;
            }
        } elseif (is_array($attributeValuesRaw)) {
            $attributeValues = $attributeValuesRaw;
        }

        if (!empty($attributeValues) && is_array($attributeValues)) {
            // Use a transaction to avoid partial writes for attributes
            DB::transaction(function () use ($attributeValues, $product) {
                $pavColumns = \Schema::getColumnListing('product_attribute_values');
                $hasValueJson = in_array('value_json', $pavColumns);
                foreach ($attributeValues as $attrId => $val) {
                    // Ensure attribute definition exists in the new table
                    $attribute = CategoryAttribute::find($attrId);
                    if (!$attribute) continue;

                    // Clear any existing values for this attribute/product
                    ProductAttributeValue::where('product_id', $product->id)
                        ->where('attribute_id', $attrId)
                        ->delete();

                    // If the value is an array, treat as multiselect or multiple values
                    if (is_array($val)) {
                        // If array items look like option IDs, create one row per option id
                        $allNumeric = true;
                        foreach ($val as $item) {
                            if (!is_numeric($item)) { $allNumeric = false; break; }
                        }

                        if ($allNumeric) {
                            foreach ($val as $optionId) {
                                $opt = AttributeOption::find($optionId);
                                if ($opt) {
                                    $data = [
                                        'product_id' => $product->id,
                                        'attribute_id' => $attrId,
                                        'attribute_option_id' => $optionId,
                                        'value' => null,
                                    ];
                                    if ($hasValueJson) { $data['value_json'] = null; }
                                    ProductAttributeValue::create($data);
                                }
                            }
                        } else {
                            // Store arbitrary array in JSON column when present, otherwise stringified into value
                            $data = [
                                'product_id' => $product->id,
                                'attribute_id' => $attrId,
                                'attribute_option_id' => null,
                            ];
                            if ($hasValueJson) {
                                $data['value'] = null;
                                $data['value_json'] = $val;
                            } else {
                                $data['value'] = json_encode($val);
                            }
                            ProductAttributeValue::create($data);
                        }
                    } else {
                        // Scalar value
                        if (is_numeric($val)) {
                            // If it matches an option id, store as attribute_option_id
                            $opt = AttributeOption::find($val);
                            if ($opt) {
                                $data = [
                                    'product_id' => $product->id,
                                    'attribute_id' => $attrId,
                                    'attribute_option_id' => $opt->id,
                                    'value' => null,
                                ];
                                if ($hasValueJson) { $data['value_json'] = null; }
                                ProductAttributeValue::create($data);
                                continue;
                            }
                        }

                        // Otherwise store as plain string value
                        $data = [
                            'product_id' => $product->id,
                            'attribute_id' => $attrId,
                            'attribute_option_id' => null,
                            'value' => is_null($val) ? null : (string) $val,
                        ];
                        if ($hasValueJson) { $data['value_json'] = null; }
                        ProductAttributeValue::create($data);
                    }
                }
            });
        }

        // If product has no subcategory_id after update and attribute values exist, infer it
        if (empty($product->subcategory_id) && !empty($attributeValues) && is_array($attributeValues)) {
            try {
                reset($attributeValues);
                $firstAttrId = key($attributeValues);
                $attr = CategoryAttribute::find($firstAttrId);
                if ($attr && isset($attr->subcategory_id)) {
                    $product->subcategory_id = $attr->subcategory_id;
                    $product->save();
                }
            } catch (\Throwable $e) {
                // ignore
            }
        }
        
        return response()->json([
            'message' => 'Product updated successfully',
            'product' => $product->fresh(['images', 'category', 'vendor'])
        ]);
    }
    
    /**
     * Update the status of a product.
     *
     * @param  \Illuminate\Http\Request  $request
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
        
        return response()->json([
            'message' => 'Product status updated successfully',
            'status' => $validated['status']
        ]);
    }

    /**
     * Toggle storefront availability (product_status) between active and inactive.
     */
    public function updateStorefrontStatus(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if (!Schema::hasColumn('products', 'product_status')) {
            return response()->json([
                'message' => 'Storefront status column is not available on this installation.'
            ], 400);
        }

        $validated = $request->validate([
            'product_status' => ['required', 'string', Rule::in(['active', 'inactive'])],
        ]);

        $product->product_status = $validated['product_status'];
        $product->save();

        return response()->json([
            'message' => 'Product storefront status updated.',
            'product_status' => $product->product_status,
        ]);
    }
    
    /**
     * Remove the specified product from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        \Log::info('Product delete requested', ['id' => $id]);
        
        try {
            $product = Product::findOrFail($id);
            \Log::info('Product found', ['product' => $product->toArray()]);
            
            // Delete related images - use empty collection if null or load relationship if not loaded
            $images = $product->images ?? collect();
            
            if ($images->count() > 0) {
                foreach ($images as $image) {
                    \Log::info('Deleting image', ['image_id' => $image->id, 'path' => $image->path]);
                    
                    if (!$image->is_external && Storage::exists('public/' . $image->path)) {
                        Storage::delete('public/' . $image->path);
                    }
                    $image->delete();
                }
            } else {
                \Log::info('No images to delete for this product');
            }
            
            $product->delete();
            \Log::info('Product deleted successfully', ['id' => $id]);
            
            return response()->json([
                'message' => 'Product deleted successfully'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error deleting product', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'message' => 'Error deleting product',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Bulk action on multiple products.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'product_ids' => 'required|array',
            'product_ids.*' => 'exists:products,id',
            'status_value' => 'nullable|string|in:pending,approved,rejected'
        ]);
        
        $count = 0;
        
        foreach ($validated['product_ids'] as $id) {
            $product = Product::find($id);
            
            if ($product) {
                switch ($validated['action']) {
                    case 'activate':
                        $statusVal = $request->status_value ?? 'approved';
                        $statusCol = Product::productStatusColumn();
                        if ($statusCol) {
                            $product->update([$statusCol => Product::resolveStatusValue($statusVal)]);
                        } else {
                            $product->update(['status' => $statusVal]);
                        }
                        break;

                    case 'deactivate':
                        $statusVal = $request->status_value ?? 'pending';
                        $statusCol = Product::productStatusColumn();
                        if ($statusCol) {
                            $product->update([$statusCol => Product::resolveStatusValue($statusVal)]);
                        } else {
                            $product->update(['status' => $statusVal]);
                        }
                        break;
                        
                    case 'delete':
                        // Delete related images
                        foreach ($product->images as $image) {
                            if (Storage::exists('public/' . $image->path)) {
                                Storage::delete('public/' . $image->path);
                            }
                            $image->delete();
                        }
                        
                        $product->delete();
                        break;
                }
                
                $count++;
            }
        }
        
        return response()->json([
            'message' => "{$count} products have been updated",
            'count' => $count
        ]);
    }
}







