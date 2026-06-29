<?php

use App\Support\SystemSettingManager;

if (! function_exists('system_settings')) {
    /**
     * Ambil instance SystemSettingManager.
     */
    function system_settings(): SystemSettingManager
    {
        return app(SystemSettingManager::class);
    }
}

if (! function_exists('system_setting')) {
    /**
     * Ambil value setting berdasarkan key.
     */
    function system_setting(string $key, mixed $default = null): mixed
    {
        return system_settings()->get(
            key: $key,
            default: $default,
        );
    }
}

if (! function_exists('system_setting_public')) {
    /**
     * Ambil public setting berdasarkan key.
     */
    function system_setting_public(string $key, mixed $default = null): mixed
    {
        return system_settings()->publicGet(
            key: $key,
            default: $default,
        );
    }
}

if (! function_exists('system_setting_bool')) {
    /**
     * Ambil setting boolean.
     */
    function system_setting_bool(string $key, bool $default = false): bool
    {
        return system_settings()->bool(
            key: $key,
            default: $default,
        );
    }
}

if (! function_exists('system_setting_public_bool')) {
    /**
     * Ambil public setting boolean.
     */
    function system_setting_public_bool(string $key, bool $default = false): bool
    {
        return system_settings()->publicBool(
            key: $key,
            default: $default,
        );
    }
}