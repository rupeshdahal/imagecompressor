<?php

use App\Models\SiteSetting;

if (!function_exists('settings')) {
    function settings(?string $key = null, $default = null)
    {
        static $cache = null;

        if ($cache === null) {
            $cache = cache()->rememberForever('site_settings_all', function () {
                try {
                    return SiteSetting::pluck('value', 'key')->toArray();
                } catch (\Exception $e) {
                    return [];
                }
            });
        }

        if ($key === null) {
            return $cache;
        }

        $value = $cache[$key] ?? null;

        if ($value === null || $value === '') {
            return $default;
        }

        return $value;
    }
}

if (!function_exists('settings_clear_cache')) {
    function settings_clear_cache(): void
    {
        cache()->forget('site_settings_all');
    }
}
