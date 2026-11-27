<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    /**
     * In-memory cache for current request lifecycle.
     */
    protected static ?array $cachedSettings = null;

    /**
     * Get a setting value by key, with optional fallback.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        if (static::$cachedSettings === null) {
            try {
                static::$cachedSettings = static::pluck('value', 'key')->toArray();
            } catch (\Throwable $e) {
                return $default;
            }
        }

        return static::$cachedSettings[$key] ?? $default;
    }

    /**
     * Set a setting value by key.
     */
    public static function set(string $key, ?string $value, string $group = 'general'): self
    {
        $setting = static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );

        if (static::$cachedSettings !== null) {
            static::$cachedSettings[$key] = $value;
        }

        return $setting;
    }

    /**
     * Clear the in-memory cache.
     */
    public static function clearCache(): void
    {
        static::$cachedSettings = null;
    }
}
