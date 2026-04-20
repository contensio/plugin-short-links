<?php

/**
 * Link Shortener - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\ShortLinks\Http\Controllers\Frontend;

use Contensio\ShortLinks\Models\ShortLink;
use Illuminate\Routing\Controller;

class RedirectController extends Controller
{
    public function __invoke(string $slug)
    {
        $link = ShortLink::where('slug', $slug)->first();

        if (! $link || ! $link->isLive()) {
            abort(404);
        }

        $link->incrementClickCount();

        return redirect($link->destination, $link->redirect_type);
    }
}
