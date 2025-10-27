<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;
use App\Models\Category;
use App\Models\ProductAttributeValue;

class Product extends Model
{
    /**
     * Append computed fields when the model is serialized
     */
    // Append computed canonical reward fields so API responses and Blade views
    // always expose the new keys regardless of whether the DB uses legacy
    // `reward_type`/`reward_amount` or the explicit columns.
    protected $appends = [
        'estimated_earned_miles',
        'can_have_cashback',
        'cashback_percentage',
        'can_have_miles',
        // Frontend convenience fields
        'featured_image_url',
        'vendor_name',
        'category_name',
        // Alias for backwards-compatibility with some UIs
        'image_url',
    ];


    protected $fillable = [
        'vendor_id',
        'category_id',
        'subcategory_id',
        'currency_id',
        'name',
        'slug',
        'description',
        'sku',
        'price',
        'sale_price',
        'quantity',
        'stock_quantity', // For backward compatibility
        'featured_image',
        // status columns in different schemas
        'status',
        'approval_status',
        'product_status',
        // reward-related DB columns
        'can_have_miles',
    'can_have_cashback',
    'cashback_percentage',
    // Note: old columns `reward_type` and `reward_amount` were removed from newer schemas.
    // We store cashback/miles using the explicit flags and numeric columns above.
        'commission_rate',
        // featured flags
        'featured', // New name for is_featured
        'is_featured', // For backward compatibility
        'tags',
        // misc
        'stock_status',
        'featured_image',
        'short_description',
        'attributes',
    'category_attributes',
        'weight',
        'dimensions',
        'views_count',
        'rating',
        'reviews_count',
        'approved_at',
        'approved_by',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'tags' => 'array',
        'attributes' => 'array',
    'category_attributes' => 'array',
        'is_featured' => 'boolean',
        'featured' => 'boolean',
        'can_have_miles' => 'boolean',
        'can_have_cashback' => 'boolean',
        'cashback_percentage' => 'decimal:2',
        'commission_rate' => 'decimal:2',
    ];

    // Relationships
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Helper methods

    public function isInStock(): bool
    {
        return $this->stock_quantity > 0;
    }

    public function getFormattedPrice(): string
    {
        $currency = $this->currency ?: Currency::getDefault();
        return $currency ? $currency->format($this->price) : 'RWF ' . number_format($this->price, 0);
    }
    
    public function getFormattedSalePrice(): string
    {
        if (!$this->sale_price) {
            return '';
        }

        $currency = $this->currency ?: Currency::getDefault();
        return $currency ? $currency->format($this->sale_price) : 'RWF ' . number_format($this->sale_price, 0);
    }
    
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    /**
     * Relationship to product_media table for flexible media types (images/videos/external links)
     */
    public function media(): HasMany
    {
        return $this->hasMany(ProductMedia::class);
    }

    /**
     * Relationship to product_attribute_values table.
     */
    public function attributeValues(): HasMany
    {
        return $this->hasMany(ProductAttributeValue::class);
    }
    
    // Accessor for backwards compatibility
    public function getQuantityAttribute()
    {
        if (array_key_exists('quantity', $this->attributes)) {
            return $this->attributes['quantity'];
        } elseif (array_key_exists('stock_quantity', $this->attributes)) {
            return $this->attributes['stock_quantity'];
        } else {
            return 0;
        }
    }
    
    // Mutator to ensure data is saved correctly to both fields
    public function setQuantityAttribute($value)
    {
        $this->attributes['quantity'] = $value;
        $this->attributes['stock_quantity'] = $value; // For backward compatibility
    }
    
    // Generate slug if not provided
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($product) {
            if (!$product->slug) {
                $product->slug = Str::slug($product->name);
            }
            // Default new products to pending approval and inactive storefront unless explicitly set
            try {
                $columns = \Illuminate\Support\Facades\Schema::getColumnListing('products');
                if (in_array('status', $columns)) {
                    if (empty($product->status) || strtolower((string)$product->status) === 'draft') {
                        $product->status = 'pending';
                    }
                }
                if (in_array('approval_status', $columns)) {
                    if (empty($product->approval_status) || strtolower((string)$product->approval_status) === 'draft') {
                        $product->approval_status = 'pending';
                    }
                }
                if (in_array('product_status', $columns)) {
                    if (empty($product->product_status)) {
                        $product->product_status = 'inactive';
                    }
                }
            } catch (\Throwable $e) {
                // ignore defaults if schema inspection fails
            }
        });
        
        static::updating(function ($product) {
            if ($product->isDirty('name') && !$product->isDirty('slug')) {
                $product->slug = Str::slug($product->name);
            }
        });
    }
    
    // Accessor for backwards compatibility
    public function getFeaturedAttribute()
    {
        return $this->attributes['featured'] ?? $this->attributes['is_featured'] ?? false;
    }
    
    // Accessor for use in views
    public function getFormattedPriceAttribute()
    {
        return $this->getFormattedPrice();
    }
    
    // Accessor for use in views
    public function getFormattedSalePriceAttribute()
    {
        return $this->getFormattedSalePrice();
    }
    

    /**
     * Compute a public URL for the product's featured image with sensible fallbacks.
     * Priority:
     * 1) Explicit featured_image (absolute URL returned as-is; storage path prefixed with /storage)
     * 2) First ProductImage path from images() relation
     * 3) UI placeholder
     */
    public function getFeaturedImageUrlAttribute(): string
    {
        try {
            // Check if there's a featured image
            if (!empty($this->featured_image)) {
                // If it's an absolute URL, return it directly
                if (filter_var($this->featured_image, FILTER_VALIDATE_URL) ||
                    str_starts_with($this->featured_image, 'http://') ||
                    str_starts_with($this->featured_image, 'https://')) {
                    return $this->featured_image;
                }
                
                // If it's a storage path, clean it and return with storage path
                $clean = ltrim($this->featured_image, '/');
                return asset('storage/' . $clean);
            }

            // Check first image from the images relationship
            $firstImage = $this->images()->orderBy('sort_order')->orderBy('id')->first();
            if ($firstImage) {
                // If it's an external URL
                if (filter_var($firstImage->path, FILTER_VALIDATE_URL) ||
                    str_starts_with($firstImage->path, 'http://') ||
                    str_starts_with($firstImage->path, 'https://')) {
                    return $firstImage->path;
                }
                
                // If it's a storage path
                $clean = ltrim($firstImage->path, '/');
                return asset('storage/' . $clean);
            }
        } catch (\Throwable $e) {
            // Log error but continue to placeholder
            \Log::error('Error getting product image: ' . $e->getMessage());
        }

        // Fallback to placeholder
        return asset('ui-assets/images/placeholder.png');
    }

    // Convenience accessors for admin listings
    public function getVendorNameAttribute(): ?string
    {
        try {
            return $this->vendor ? ($this->vendor->business_name ?? $this->vendor->name ?? null) : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function getCategoryNameAttribute(): ?string
    {
        try {
            return $this->category ? ($this->category->name ?? null) : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    // Provide image_url alias expected by some Vue components
    public function getImageUrlAttribute(): string
    {
        return $this->featured_image_url;
    }
    /**
     * Determine which column stores product status in this database.
     * Returns the first matching column name or null.
     */
    public static function productStatusColumn(): ?string
    {
        // Prefer explicit approval/status columns over storefront activation
        // so admin approval screens behave as expected.
        foreach (['status', 'approval_status', 'product_status'] as $col) {
            if (Schema::hasColumn('products', $col)) {
                return $col;
            }
        }

        return null;
    }

    /**
     * Resolve a logical status (active/approved/pending/inactive) to the
     * actual value used in the underlying status column.
     */
    public static function resolveStatusValue(string $logical): string
    {
        $col = self::productStatusColumn();

        // Normalize input
        $logical = strtolower($logical);

        if (!$col) {
            // No status column — return logical value as-is
            return $logical;
        }

        // Mapping for different column schemas
        if ($col === 'status' || $col === 'approval_status') {
            // These columns typically store: draft, pending, approved, rejected
            return match ($logical) {
                'active' => 'approved',
                'approved' => 'approved',
                'pending' => 'pending',
                'inactive' => 'rejected',
                'rejected' => 'rejected',
                default => $logical,
            };
        }

        if ($col === 'product_status') {
            // product_status typically uses: active, inactive
            return match ($logical) {
                'approved' => 'active',
                'active' => 'active',
                'inactive' => 'inactive',
                'pending' => 'inactive',
                default => $logical,
            };
        }

        return $logical;
    }

    /**
     * Scope to query products by logical status across different schemas.
     * Usage: Product::whereProductStatus('active')->get();
     */
    public function scopeWhereProductStatus($query, string $logicalStatus)
    {
        $col = self::productStatusColumn();
        if (!$col) {
            return $query; // nothing to filter on
        }

        $logical = strtolower($logicalStatus);

        // If we're using the approval/status column, treat draft as pending
        if (in_array($col, ['status', 'approval_status'])) {
            if ($logical === 'pending') {
                return $query->whereIn($col, ['pending', 'draft']);
            }
        }

        $value = self::resolveStatusValue($logical);
        return $query->where($col, $value);
    }

    // Instance helpers
    public function isActive(): bool
    {
        $col = self::productStatusColumn();
        if (!$col) {
            return ($this->status ?? null) === 'active';
        }

        $mapped = self::resolveStatusValue('active');
        return ($this->{$col} ?? null) === $mapped;
    }

    public function isPending(): bool
    {
        $col = self::productStatusColumn();
        if (!$col) {
            return ($this->status ?? null) === 'pending';
        }

        $mapped = self::resolveStatusValue('pending');
        return ($this->{$col} ?? null) === $mapped;
    }

    /**
     * Filter and map an incoming attribute array so it only contains
     * keys that exist in the products table and maps logical frontend
     * fields (status, rewards, featured, quantity) into the actual
     * DB columns present in this schema.
     *
     * @param  array  $attrs
     * @return array
     */
    public static function filterAttributesForSave(array $attrs): array
    {
    $columns = Schema::getColumnListing('products');
    // Convenience flag used during mapping: does this schema have a JSON `attributes` column?
    $hasAttributesCol = in_array('attributes', $columns);

        // Map logical status into actual status column
        if (isset($attrs['status'])) {
            $statusCol = self::productStatusColumn();
            if ($statusCol) {
                $attrs[$statusCol] = self::resolveStatusValue($attrs['status']);
            }
            unset($attrs['status']);
        }

        // Map reward/commission frontend fields into explicit cashback/miles columns and flags.
        // We intentionally do NOT use the old `reward_type`/`reward_amount` columns (they were removed).
        // Support both new and legacy frontend keys and translate into DB columns present.
        {
            // Read global toggle for product-level miles
            $productLevelMiles = Setting::get('product_level_miles_enabled', false);

            // Prefer explicit flags if provided. Also ensure we persist
            // explicit false when the checkbox was unchecked so the DB is
            // updated correctly (HTML omits unchecked checkboxes).
            if (isset($attrs['can_have_cashback'])) {
                $attrs['can_have_cashback'] = (bool) $attrs['can_have_cashback'];
            }
            if (isset($attrs['can_have_miles'])) {
                $attrs['can_have_miles'] = (bool) $attrs['can_have_miles'];
            }

            // If the frontend provided the 'enabled' style booleans (miles_enabled / cashback_enabled)
            // normalize them into the explicit DB columns when those columns exist.
            if (isset($attrs['cashback_enabled']) && in_array('can_have_cashback', $columns)) {
                $attrs['can_have_cashback'] = (bool) $attrs['cashback_enabled'];
            }
            if (isset($attrs['miles_enabled']) && in_array('can_have_miles', $columns)) {
                $attrs['can_have_miles'] = (bool) $attrs['miles_enabled'];
            }

            // Support legacy frontend booleans
            $cashbackEnabled = $attrs['can_have_cashback'] ?? $attrs['cashback_enabled'] ?? false;
            $milesEnabled = $attrs['can_have_miles'] ?? $attrs['miles_enabled'] ?? false;

            if ($cashbackEnabled) {
                // Ensure DB flag is set where supported
                if (in_array('can_have_cashback', $columns)) {
                    $attrs['can_have_cashback'] = true;
                }
                // Store numeric percentage if the column exists
                if (isset($attrs['cashback_percentage'])) {
                    if (in_array('cashback_percentage', $columns)) {
                        // Persist to top-level column when present
                        $attrs['cashback_percentage'] = $attrs['cashback_percentage'];
                    } elseif ($hasAttributesCol) {
                        // Persist into JSON attributes when explicit numeric column missing
                        $currentAttr = [];
                        if (isset($attrs['attributes'])) {
                            if (is_string($attrs['attributes'])) {
                                $decoded = json_decode($attrs['attributes'], true);
                                $currentAttr = is_array($decoded) ? $decoded : [];
                            } elseif (is_array($attrs['attributes'])) {
                                $currentAttr = $attrs['attributes'];
                            }
                        }
                        $currentAttr['rewards'] = $currentAttr['rewards'] ?? [];
                        $currentAttr['rewards']['cashback'] = $currentAttr['rewards']['cashback'] ?? [];
                        $currentAttr['rewards']['cashback']['enabled'] = true;
                        $currentAttr['rewards']['cashback']['percentage'] = $attrs['cashback_percentage'];
                        $attrs['attributes'] = $currentAttr;
                        // Remove top-level numeric key to avoid later filtering issues
                        unset($attrs['cashback_percentage']);
                    }
                }
            } else {
                // If not enabled, ensure we don't accidentally persist an old percentage
                if (in_array('cashback_percentage', $columns) && isset($attrs['cashback_percentage'])) {
                    // Keep as provided only if explicitly set and enabled; otherwise drop
                    unset($attrs['cashback_percentage']);
                }
            }

            if ($milesEnabled) {
                if (in_array('can_have_miles', $columns)) {
                    $attrs['can_have_miles'] = true;
                }
                // We do NOT persist a per-product miles amount here. The system
                // uses a common conversion rate (global setting) to calculate
                // earned miles, and another table handles actual miles values.
                // Only persist the enabled flag (either top-level boolean or
                // inside attributes JSON depending on schema).
                if ($hasAttributesCol) {
                    $currentAttr = [];
                    if (isset($attrs['attributes'])) {
                        if (is_string($attrs['attributes'])) {
                            $decoded = json_decode($attrs['attributes'], true);
                            $currentAttr = is_array($decoded) ? $decoded : [];
                        } elseif (is_array($attrs['attributes'])) {
                            $currentAttr = $attrs['attributes'];
                        }
                    }
                    $currentAttr['rewards'] = $currentAttr['rewards'] ?? [];
                    $currentAttr['rewards']['miles'] = $currentAttr['rewards']['miles'] ?? [];
                    $currentAttr['rewards']['miles']['enabled'] = true;
                    // Do not set a 'reward' amount here; it's computed globally.
                    $attrs['attributes'] = $currentAttr;
                }
            } else {
                // We don't persist per-product miles here; any provided 'miles_reward'
                // should not be included in the top-level $attrs array. No explicit
                // unset needed since later cleaning removes unknown columns.
            }

            // Remove legacy UI-only keys we don't want to persist
            if (isset($attrs['cashback_enabled'])) unset($attrs['cashback_enabled']);
            if (isset($attrs['miles_enabled'])) unset($attrs['miles_enabled']);

            // Backwards compatibility: if this deployment still uses the legacy
            // `reward_type` / `reward_amount` columns (and does NOT have the
            // explicit can_have_cashback/cashback_percentage columns), translate
            // the admin/frontend toggles into those legacy columns so updates
            // still persist.
            if ((in_array('reward_type', $columns) || in_array('reward_amount', $columns))) {
                // Prefer mapping cashback over miles when both flags are present
                if ($cashbackEnabled) {
                    if (in_array('reward_type', $columns)) {
                        $attrs['reward_type'] = 'cashback';
                    }

                    if (isset($attrs['cashback_percentage']) && in_array('reward_amount', $columns)) {
                        $attrs['reward_amount'] = $attrs['cashback_percentage'];
                    } elseif (in_array('reward_amount', $columns) && !isset($attrs['reward_amount'])) {
                        // Leave existing reward_amount alone if not provided
                    }

                } elseif ($milesEnabled) {
                    if (in_array('reward_type', $columns)) {
                        $attrs['reward_type'] = 'miles';
                    }

                    // Deprecated per-product miles amount is not persisted as a top-level
                    // column. We intentionally do NOT map a frontend `miles_reward`
                    // into any DB column here. Reward amounts are handled either by
                    // legacy `reward_amount` (when explicitly present) or via the
                    // attributes JSON. This keeps behavior consistent across
                    // deployments and avoids writing a non-existent `miles_reward` column.
                } else {
                    // Explicitly clear legacy reward when neither enabled
                    if (in_array('reward_type', $columns)) {
                        $attrs['reward_type'] = 'none';
                    }
                    if (in_array('reward_amount', $columns)) {
                        $attrs['reward_amount'] = null;
                    }
                }
            }
        }

        // If this deployment doesn't have explicit cashback/miles columns and
        // also doesn't have the legacy reward_type/reward_amount columns, fall
        // back to storing rewards information in the JSON `attributes` column
        // if that column exists. This ensures admin edits are persisted even on
        // schemas where dedicated reward columns were removed.
    // Consider explicit reward columns (we don't depend on per-product miles amount)
    $hasExplicitRewardCols = in_array('can_have_cashback', $columns) || in_array('cashback_percentage', $columns) || in_array('can_have_miles', $columns);
        $hasLegacyRewardCols = in_array('reward_type', $columns) || in_array('reward_amount', $columns);
        $hasAttributesCol = in_array('attributes', $columns);

        if (!$hasExplicitRewardCols && !$hasLegacyRewardCols && $hasAttributesCol) {
            $current = [];
            if (isset($attrs['attributes'])) {
                if (is_string($attrs['attributes'])) {
                    $decoded = json_decode($attrs['attributes'], true);
                    $current = is_array($decoded) ? $decoded : [];
                } elseif (is_array($attrs['attributes'])) {
                    $current = $attrs['attributes'];
                }
            }

            $rewards = $current['rewards'] ?? [];

            // cashback
            if ($cashbackEnabled) {
                $rewards['cashback'] = [
                    'enabled' => true,
                    'percentage' => isset($attrs['cashback_percentage']) ? $attrs['cashback_percentage'] : ($rewards['cashback']['percentage'] ?? null),
                ];
            } else {
                $rewards['cashback'] = ['enabled' => false, 'percentage' => null];
            }

            // miles
            if ($milesEnabled) {
                // Do not persist a per-product miles amount; only record enabled flag.
                $rewards['miles'] = [
                    'enabled' => true,
                    'reward' => $rewards['miles']['reward'] ?? null,
                ];
            } else {
                $rewards['miles'] = ['enabled' => false, 'reward' => null];
            }

            $current['rewards'] = $rewards;

            // Also persist commission_rate into attributes if explicit column missing
            if (!in_array('commission_rate', $columns) && isset($attrs['commission_rate'])) {
                $current['commission_rate'] = $attrs['commission_rate'];
                // Remove top-level commission_rate because it doesn't exist as column
                unset($attrs['commission_rate']);
            }

            $attrs['attributes'] = $current;
            // Remove any individual reward keys so filtering below only keeps attributes
            if (isset($attrs['cashback_percentage'])) unset($attrs['cashback_percentage']);
            // intentionally ignore any provided 'miles_reward' here
            if (isset($attrs['can_have_cashback'])) unset($attrs['can_have_cashback']);
            if (isset($attrs['can_have_miles'])) unset($attrs['can_have_miles']);
        }

        // Map featured into is_featured if that column exists
        if (in_array('is_featured', $columns)) {
            if (isset($attrs['featured'])) {
                $attrs['is_featured'] = $attrs['featured'];
            }
            if (!in_array('featured', $columns)) {
                unset($attrs['featured']);
            }
        }

        // Ensure stock_quantity is set when quantity is provided
        if (in_array('stock_quantity', $columns) && isset($attrs['quantity'])) {
            $attrs['stock_quantity'] = $attrs['quantity'];
        }

        // Ensure stock_status maps if provided by frontend
        if (isset($attrs['stock_status']) && in_array('stock_status', $columns)) {
            $attrs['stock_status'] = $attrs['stock_status'];
        }

        // Preserve featured_image if provided
        if (isset($attrs['featured_image']) && in_array('featured_image', $columns)) {
            $attrs['featured_image'] = $attrs['featured_image'];
        }

        // Finally, only keep keys that actually exist in the products table
        $filtered = [];
        foreach ($attrs as $k => $v) {
            if (in_array($k, $columns)) {
                $filtered[$k] = $v;
            }
        }

        return $filtered;
    }

    /**
     * Calculate how many miles are earned for a given price using global settings.
     * Uses the admin reward setting `miles_conversion_rate` (RWF per mile) by default.
     *
     * @param  float|int  $price
     * @return float
     */
    public static function calculateMilesForPrice($price): float
    {
        $price = (float) $price;
        // Prefer the explicit conversion rate (RWF per mile) used on the Rewards admin page.
        // Some deployments historically used different setting keys; to be resilient
        // we try the primary key and fall back to the other commonly-used key.
        // Finally fall back to a safe numeric default to avoid division by zero.
        $rateSetting = Setting::get('miles_conversion_rate', null);
        if (empty($rateSetting)) {
            $rateSetting = Setting::get('miles_to_currency_rate', null);
        }

        $rate = (float) ($rateSetting ?? 1000.00);

        // Guard against invalid or zero rate to avoid division by zero
        if ($rate <= 0.0) {
            return 0.0;
        }

        // miles = price / rate (rounded to 2 decimals for display)
        return round($price / $rate, 2);
    }

    /**
     * Accessor to return estimated earned miles for this product's price
     * when serialized to JSON or accessed in views.
     *
     * @return float
     */
    public function getEstimatedEarnedMilesAttribute(): float
    {
        return self::calculateMilesForPrice($this->price ?? 0);
    }

    /**
     * Accessor for canonical can_have_cashback flag.
     * If explicit column exists, use it; otherwise infer from legacy reward_type.
     */
    public function getCanHaveCashbackAttribute()
    {
        $columns = Schema::getColumnListing('products');
        if (in_array('can_have_cashback', $columns)) {
            return (bool) ($this->attributes['can_have_cashback'] ?? false);
        }

        // Fallback: legacy reward_type indicates cashback
        if (array_key_exists('reward_type', $this->attributes)) {
            return ($this->attributes['reward_type'] === 'cashback');
        }

        // Fallback: attributes JSON may carry reward info when explicit columns are missing
        if (isset($this->attributes['attributes'])) {
            $attr = $this->attributes['attributes'];
            if (is_string($attr)) {
                $decoded = json_decode($attr, true);
                $attr = is_array($decoded) ? $decoded : [];
            }
            if (isset($attr['rewards']['cashback']['enabled'])) {
                return (bool) $attr['rewards']['cashback']['enabled'];
            }
        }

        return false;
    }

    /**
     * Accessor for canonical cashback_percentage.
     * Prefer explicit column; otherwise read from legacy reward_amount when reward_type is cashback.
     */
    public function getCashbackPercentageAttribute()
    {
        $columns = Schema::getColumnListing('products');
        if (in_array('cashback_percentage', $columns)) {
            return isset($this->attributes['cashback_percentage']) ? (float) $this->attributes['cashback_percentage'] : null;
        }

        if (array_key_exists('reward_type', $this->attributes) && ($this->attributes['reward_type'] === 'cashback') && array_key_exists('reward_amount', $this->attributes)) {
            return isset($this->attributes['reward_amount']) ? (float) $this->attributes['reward_amount'] : null;
        }

        // Fallback to attributes JSON
        if (isset($this->attributes['attributes'])) {
            $attr = $this->attributes['attributes'];
            if (is_string($attr)) {
                $decoded = json_decode($attr, true);
                $attr = is_array($decoded) ? $decoded : [];
            }
            if (isset($attr['rewards']['cashback']['percentage'])) {
                return (float) $attr['rewards']['cashback']['percentage'];
            }
            // also support storage under rewards.cashback->percentage
            if (isset($attr['rewards']['cashback']['percentage'])) {
                return (float) $attr['rewards']['cashback']['percentage'];
            }
        }

        return null;
    }

    /**
     * Accessor for canonical can_have_miles flag.
     */
    public function getCanHaveMilesAttribute()
    {
        $columns = Schema::getColumnListing('products');
        if (in_array('can_have_miles', $columns)) {
            return (bool) ($this->attributes['can_have_miles'] ?? false);
        }

        if (array_key_exists('reward_type', $this->attributes)) {
            return ($this->attributes['reward_type'] === 'miles');
        }

        // Fallback: attributes JSON
        if (isset($this->attributes['attributes'])) {
            $attr = $this->attributes['attributes'];
            if (is_string($attr)) {
                $decoded = json_decode($attr, true);
                $attr = is_array($decoded) ? $decoded : [];
            }
            if (isset($attr['rewards']['miles']['enabled'])) {
                return (bool) $attr['rewards']['miles']['enabled'];
            }
        }

        return false;
    }

    // Note: the per-product `miles_reward` numeric field is deprecated and
    // intentionally not exposed as a canonical attribute on the model. Use
    // `can_have_miles` and `estimated_earned_miles` instead.
}
