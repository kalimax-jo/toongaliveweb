<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContractSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'description'
    ];

    /**
     * Get a setting value by key
     */
    public static function getValue($key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set a setting value by key
     */
    public static function setValue($key, $value, $description = null)
    {
        return static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'description' => $description
            ]
        );
    }

    /**
     * Get all settings as key-value pairs
     */
    public static function getAllSettings()
    {
        return static::all()->pluck('value', 'key')->toArray();
    }

    /**
     * Get all settings with descriptions
     */
    public static function getAllWithDescriptions()
    {
        return static::all()->map(function ($setting) {
            return [
                'key' => $setting->key,
                'value' => $setting->value,
                'description' => $setting->description,
            ];
        })->keyBy('key');
    }
}
