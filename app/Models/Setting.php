<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public const CACHE_KEY = 'kadis_site_settings';

    public const DEFAULTS = [
        'store_phone' => '+375 (29) 643-44-94',
        'store_address' => 'Минск, ул. Лобанка, 81',
        'store_email' => 'kadiscosmetics@gmail.com',
        'store_instagram' => 'https://www.instagram.com/kadis_by/',
        'store_facebook' => 'https://facebook.com',
        'store_hours' => '09:00 — 23:00',
        'shipping_courier' => '7.00',
        'shipping_belpost' => '6.00',
        'shipping_europost' => '5.00',
        'free_shipping_threshold' => '100.00',
    ];

    public static function allCached(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, function () {
                $db = static::pluck('value', 'key')->toArray();
                return array_merge(self::DEFAULTS, $db);
            });
        } catch (\Throwable $e) {
            return self::DEFAULTS;
        }
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $all = self::allCached();
        if (array_key_exists($key, $all) && $all[$key] !== null && $all[$key] !== '') {
            return $all[$key];
        }
        return $default ?? (self::DEFAULTS[$key] ?? null);
    }

    public static function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            static::updateOrCreate(
                ['key' => $key],
                ['value' => $value === null ? '' : (string)$value]
            );
        }
        Cache::forget(self::CACHE_KEY);
    }
}
