<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TermsSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'setting_key',
        'setting_value'
    ];

    /**
     * Get a specific setting value
     */
    public static function getValue(string $key, $default = null)
    {
        $setting = static::where('setting_key', $key)->first();
        return $setting ? $setting->setting_value : $default;
    }

    /**
     * Set a specific setting value
     */
    public static function setValue(string $key, $value): void
    {
        static::updateOrCreate(
            ['setting_key' => $key],
            ['setting_value' => $value]
        );
    }

    /**
     * Get all settings as an associative array
     */
    public static function getAllSettings(): array
    {
        return static::pluck('setting_value', 'setting_key')->toArray();
    }

    /**
     * Update multiple settings at once
     */
    public static function updateSettings(array $settings): void
    {
        foreach ($settings as $key => $value) {
            static::setValue($key, $value);
        }
    }
}