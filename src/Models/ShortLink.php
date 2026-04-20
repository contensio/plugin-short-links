<?php

/**
 * Link Shortener - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\ShortLinks\Models;

use Contensio\Models\PluginEntry;
use Contensio\ShortLinks\Support\ShortLinkConfig;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * A short link stored in contensio_plugin_entries.
 *
 * Column mapping:
 *   title   -> label (human-readable name, optional)
 *   slug    -> short slug (the /go/slug part)
 *   content -> destination URL
 *   status  -> active / inactive
 *   data    -> { click_count, expires_at, redirect_type }
 */
class ShortLink extends PluginEntry
{
    const PLUGIN = 'contensio/plugin-short-links';

    protected $attributes = [
        'plugin' => 'contensio/plugin-short-links',
        'type'   => 'link',
        'status' => 'active',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('short-links', fn ($q) => $q
            ->where('plugin', 'contensio/plugin-short-links')
            ->where('type', 'link')
        );
    }

    /* ── Column mapping ────────────────────────────────────────────────── */

    public function getLabelAttribute(): ?string { return $this->title; }
    public function setLabelAttribute(?string $v): void { $this->attributes['title'] = $v; }

    public function getDestinationAttribute(): ?string { return $this->content; }
    public function setDestinationAttribute(?string $v): void { $this->attributes['content'] = $v; }

    public function getIsActiveAttribute(): bool
    {
        return ($this->attributes['status'] ?? 'active') === 'active';
    }
    public function setIsActiveAttribute(bool $v): void
    {
        $this->attributes['status'] = $v ? 'active' : 'inactive';
    }

    public function getClickCountAttribute(): int
    {
        return (int) ($this->data['click_count'] ?? 0);
    }

    public function getExpiresAtAttribute(): ?string
    {
        return $this->data['expires_at'] ?? null;
    }
    public function setExpiresAtAttribute(?string $v): void
    {
        $this->setDataField('expires_at', $v ?: null);
    }

    public function getRedirectTypeAttribute(): int
    {
        return (int) ($this->data['redirect_type'] ?? 302);
    }
    public function setRedirectTypeAttribute(int $v): void
    {
        $this->setDataField('redirect_type', $v);
    }

    /* ── Scopes ────────────────────────────────────────────────────────── */

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /* ── Helpers ───────────────────────────────────────────────────────── */

    public function shortUrl(): string
    {
        $prefix = ShortLinkConfig::get('prefix', 'go');
        return url($prefix . '/' . $this->slug);
    }

    public function isExpired(): bool
    {
        $exp = $this->expires_at;
        return $exp !== null && now()->gt($exp);
    }

    public function isLive(): bool
    {
        return $this->is_active && ! $this->isExpired();
    }

    /**
     * Atomically increment the click counter in the JSON data column.
     */
    public function incrementClickCount(): void
    {
        DB::table('contensio_plugin_entries')
            ->where('id', $this->id)
            ->update([
                'data' => DB::raw(
                    "JSON_SET(COALESCE(data, '{}'), '$.click_count'," .
                    " COALESCE(JSON_EXTRACT(data, '$.click_count'), 0) + 1)"
                ),
            ]);
    }

    /**
     * Generate a unique random slug (6 alphanumeric characters).
     */
    public static function generateSlug(): string
    {
        do {
            $slug = Str::lower(Str::random(6));
        } while (static::where('slug', $slug)->exists());

        return $slug;
    }

    /* ── Private ───────────────────────────────────────────────────────── */

    private function setDataField(string $key, mixed $value): void
    {
        $data       = $this->data ?? [];
        $data[$key] = $value;
        $this->attributes['data'] = json_encode($data);
    }
}
