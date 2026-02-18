<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

final class Settings
{
    private const CACHE_KEY = 'settings.kv';

    /**
     * @return array<string, string|null>
     */
    private static function all(): array
    {
        /** @var array<string, string|null> $kv */
        $kv = Cache::rememberForever(self::CACHE_KEY, function (): array {
            return Setting::query()->pluck('value', 'key')->all();
        });

        return $kv;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = self::all();

        return array_key_exists($key, $all) ? $all[$key] : $default;
    }

    public static function getInt(string $key, int $default = 0): int
    {
        $value = self::get($key, null);

        if ($value === null || $value === '') {
            return $default;
        }

        return (int) $value;
    }

    public static function set(string $key, string|null $value, string $group = 'general'): void
    {
        Setting::query()->updateOrCreate(
            ['key' => $key],
            [
                'group' => $group,
                'value' => $value,
            ],
        );

        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @param  array<string, string|null>  $items
     */
    public static function setMany(array $items, string $group = 'general'): void
    {
        foreach ($items as $key => $value) {
            self::set((string) $key, $value, $group);
        }
    }
}

