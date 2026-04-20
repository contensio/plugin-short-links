<?php

/**
 * Link Shortener - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\ShortLinks;

use Contensio\ShortLinks\Support\ShortLinkConfig;
use Contensio\Support\Hook;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class ShortLinksServiceProvider extends ServiceProvider
{
    protected string $ns = 'contensio-short-links';

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', $this->ns);

        // Admin routes (always available)
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');

        // Public redirect route - prefix is configurable, register after boot
        $this->app->booted(function () {
            $prefix = ShortLinkConfig::get('prefix', 'go');
            if ($prefix) {
                Route::middleware('web')
                    ->get('/' . ltrim($prefix, '/') . '/{slug}',
                        \Contensio\ShortLinks\Http\Controllers\Frontend\RedirectController::class)
                    ->name('contensio-short-links.redirect')
                    ->where('slug', '[a-zA-Z0-9\-]+');
            }
        });

        Hook::add('contensio/admin/settings-cards', function () {
            return view($this->ns . '::partials.settings-hub-card')->render();
        });
    }
}
