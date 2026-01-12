<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'parent_id',
        'color',
        'icon',
        'icon_url',
        'default_commission_rate',
        'default_reward_type',
    'is_active',
        'sort_order',
        'settings'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'settings' => 'array',
        'parent_id' => 'integer',
        'default_commission_rate' => 'decimal:2'
    ];

    // Parent/child relationships for hierarchical categories
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Relationships
    public function vendors(): HasMany
    {
        return $this->hasMany(Vendor::class);
    }

    // Many-to-many relationship with vendors
    public function vendorsMultiple(): BelongsToMany
    {
        return $this->belongsToMany(Vendor::class, 'vendor_categories')
            ->withPivot(['commission_rate', 'reward_type', 'is_primary'])
            ->withTimestamps();
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function featuredLandingProducts(): HasMany
    {
        return $this->hasMany(CategoryFeaturedProduct::class);
    }

    // Scopes
    public function scopeEnabled($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    // Accessors & Mutators
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = \Str::slug($value);
    }

    // Helper methods
    public function getTotalRevenue()
    {
        return $this->orders()->where('payment_status', 'paid')->sum('total_amount');
    }

    public function getActiveVendorsCount()
    {
        // Vendor.status column exists per migrations; still be explicit about expected value
        return $this->vendors()->where('status', 'approved')->count();
    }

    public function getActiveProductsCount()
    {
        try {
            return $this->products()->whereProductStatus('approved')->count();
        } catch (\Exception $e) {
            \Log::warning('Category::getActiveProductsCount fallback due to: ' . $e->getMessage());
            // Fallbacks: stock_status -> in_stock, else total count
            if (\Schema::hasColumn('products', 'stock_status')) {
                return $this->products()->where('stock_status', 'in_stock')->count();
            }
            return $this->products()->count();
        }
    }
}
