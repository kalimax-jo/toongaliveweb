<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    protected $fillable = [
        'code',
        'symbol', 
        'name',
        'exchange_rate',
        'is_default',
        'is_active'
    ];

    protected $casts = [
        'exchange_rate' => 'decimal:4',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get the default currency for the system
     */
    public static function getDefault()
    {
        return static::where('is_default', true)->first();
    }

    /**
     * Get all active currencies
     */
    public static function getActive()
    {
        return static::where('is_active', true)->get();
    }

    /**
     * Format an amount with this currency
     */
    public function format($amount)
    {
        return $this->symbol . ' ' . number_format($amount, 0);
    }

    /**
     * Get products that use this currency
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get orders that use this currency
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
