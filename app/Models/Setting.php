<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'type'];

    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = Cache::remember('store_settings', 300, function () {
            return static::query()->pluck('value', 'key')->toArray();
        });

        return $settings[$key] ?? $default;
    }

    public static function set(string $key, mixed $value, string $type = 'string'): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => is_array($value) ? json_encode($value) : (string) $value, 'type' => $type]
        );

        Cache::forget('store_settings');
    }

    public static function getJson(string $key, array $default = []): array
    {
        $val = static::get($key);
        if (is_string($val)) {
            $decoded = json_decode($val, true);
            return is_array($decoded) ? $decoded : $default;
        }
        return $default;
    }

    /** Convenience helpers for common settings */
    public static function storeName(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        return static::get("store_name_{$locale}") 
            ?? static::get('store_name_fr') 
            ?? config('app.name');
    }

    public static function primaryColor(): string
    {
        return static::get('primary_color', '#14325c');
    }

    public static function accentColor(): string
    {
        return static::get('accent_color', '#ffc43d');
    }

    public static function logo(): ?string
    {
        $path = static::get('logo');
        return $path ? asset('storage/' . $path) : null;
    }
}
