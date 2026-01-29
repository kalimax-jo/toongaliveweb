<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'category',
        'label',
        'description',
        'is_public'
    ];

    protected $casts = [
        'is_public' => 'boolean',
    ];

    /**
     * Get a setting value by key
     */
    public static function get($key, $default = null)
    {
        $setting = Cache::remember("setting.{$key}", 3600, function () use ($key) {
            return static::where('key', $key)->first();
        });

        if (!$setting) {
            return $default;
        }

        return static::castValue($setting->value, $setting->type);
    }

    /**
     * Set a setting value
     */
    public static function set($key, $value, $type = 'string')
    {
        $setting = static::where('key', $key)->first();

        if ($setting) {
            $setting->value = static::prepareValue($value, $type);
            $setting->type = $type;
            $setting->save();
        } else {
            $setting = static::create([
                'key' => $key,
                'value' => static::prepareValue($value, $type),
                'type' => $type,
                'category' => 'general',
                'label' => $key,
                'description' => null,
                'is_public' => false
            ]);
        }

        Cache::forget("setting.{$key}");
        return $setting;
    }

    /**
     * Get settings by category
     */
    public static function getByCategory($category)
    {
        return Cache::remember("settings.category.{$category}", 3600, function () use ($category) {
            return static::where('category', $category)->get()->mapWithKeys(function ($setting) {
                return [$setting->key => static::castValue($setting->value, $setting->type)];
            });
        });
    }

    /**
     * Get all public settings (for frontend)
     */
    public static function getPublic()
    {
        return Cache::remember('settings.public', 3600, function () {
            return static::where('is_public', true)->get()->mapWithKeys(function ($setting) {
                return [$setting->key => static::castValue($setting->value, $setting->type)];
            });
        });
    }

    /**
     * Get all public settings as array (for views)
     */
    public static function getPublicSettings()
    {
        return static::getPublic()->toArray();
    }

    /**
     * Cast value to appropriate type
     */
    protected static function castValue($value, $type)
    {
        switch ($type) {
            case 'boolean':
                return filter_var($value, FILTER_VALIDATE_BOOLEAN);
            case 'integer':
                return (int) $value;
            case 'float':
                return (float) $value;
            case 'json':
            case 'array':
                return json_decode($value, true);
            default:
                return $value;
        }
    }

    /**
     * Prepare value for storage
     */
    protected static function prepareValue($value, $type)
    {
        switch ($type) {
            case 'boolean':
                return $value ? '1' : '0';
            case 'json':
            case 'array':
                return json_encode($value);
            default:
                return (string) $value;
        }
    }

    /**
     * Clear all setting cache
     */
    public static function clearCache()
    {
        Cache::flush(); // You might want to be more specific in production
    }
}
