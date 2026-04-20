<?php

/**
 * Link Shortener - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\ShortLinks\Http\Controllers\Admin;

use Contensio\ShortLinks\Support\ShortLinkConfig;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ShortLinkSettingsController extends Controller
{
    public function show()
    {
        $config = ShortLinkConfig::all();

        return view('contensio-short-links::admin.settings', compact('config'));
    }

    public function save(Request $request)
    {
        $request->validate([
            'prefix'               => ['required', 'string', 'max:30', 'regex:/^[a-z0-9\-]+$/'],
            'default_redirect_type' => 'required|in:301,302',
        ]);

        ShortLinkConfig::save([
            'prefix'               => trim($request->input('prefix')),
            'default_redirect_type' => (int) $request->input('default_redirect_type'),
        ]);

        return back()->with('success', 'Settings saved. If you changed the prefix, existing short URLs on the old prefix will stop working.');
    }
}
