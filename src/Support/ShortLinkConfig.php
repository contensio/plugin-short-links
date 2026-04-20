<?php

/**
 * Link Shortener - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\ShortLinks\Support;

use Contensio\Models\Setting;

class ShortLinkConfig
{
    const PLUGIN = 'contensio/plugin-short-links';

    protected static ?array $cache = null;

    public static function defaults(): array
    {
        return [
            'prefix'               => 'go',
            'default_redirect_type' => 302,
        ];
    }

    public static function all(): array
    {
        if (static::$cache !== null) {
            return static::$cache;
        }

        try {
            $raw   = Setting::where('module', 'plugin_options')
                ->where('setting_key', static::PLUGIN)
                ->value('value');
            $saved = $raw ? (json_decode($raw, true) ?? []) : [];
        } catch (\Throwable) {
            $saved = [];
        }

        return static::$cache = array_replace(static::defaults(), $saved);
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return static::all()[$key] ?? $default;
    }

    public static function save(array $data): void
    {
        static::$cache = null;
        Setting::updateOrCreate(
            [
                'module'      => 'plugin_options',
                'setting_key' => static::PLUGIN,
            ],
            [
                'value'  => json_encode($data),
                'plugin' => static::PLUGIN,
            ]
        );
    }

    public static function flush(): void
    {
        static::$cache = null;
    }
}
