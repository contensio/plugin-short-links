<?php

/**
 * Link Shortener - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\ShortLinks\Http\Controllers\Admin;

use Contensio\ShortLinks\Models\ShortLink;
use Contensio\ShortLinks\Support\ShortLinkConfig;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ShortLinkController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $links = ShortLink::query()
            ->when($status === 'active',   fn ($q) => $q->where('status', 'active'))
            ->when($status === 'inactive', fn ($q) => $q->where('status', 'inactive'))
            ->latest()
            ->paginate(30)
            ->withQueryString();

        $counts = [
            'all'      => ShortLink::count(),
            'active'   => ShortLink::where('status', 'active')->count(),
            'inactive' => ShortLink::where('status', 'inactive')->count(),
        ];

        $totalClicks = ShortLink::get()->sum('click_count');
        $prefix      = ShortLinkConfig::get('prefix', 'go');

        return view('contensio-short-links::admin.index',
            compact('links', 'status', 'counts', 'totalClicks', 'prefix'));
    }

    public function create()
    {
        $prefix      = ShortLinkConfig::get('prefix', 'go');
        $defaultType = ShortLinkConfig::get('default_redirect_type', 302);

        return view('contensio-short-links::admin.form', [
            'link'        => null,
            'prefix'      => $prefix,
            'defaultType' => $defaultType,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        ShortLink::create($data);

        return redirect()->route('contensio-short-links.index')
            ->with('success', 'Short link created.');
    }

    public function edit(int $id)
    {
        $link   = ShortLink::findOrFail($id);
        $prefix = ShortLinkConfig::get('prefix', 'go');

        return view('contensio-short-links::admin.form',
            compact('link', 'prefix'));
    }

    public function update(Request $request, int $id)
    {
        $link = ShortLink::findOrFail($id);
        $link->update($this->validated($request, $id));

        return redirect()->route('contensio-short-links.index')
            ->with('success', 'Short link updated.');
    }

    public function destroy(int $id)
    {
        ShortLink::findOrFail($id)->delete();

        return back()->with('success', 'Short link deleted.');
    }

    /* ── Private helpers ─────────────────────────────────────────────────── */

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $slugUnique = 'unique:contensio_plugin_entries,slug';
        if ($ignoreId) {
            $slugUnique .= ',' . $ignoreId;
        }

        $request->validate([
            'label'         => 'nullable|string|max:150',
            'slug'          => ['required', 'string', 'max:100', 'regex:/^[a-z0-9\-]+$/', $slugUnique],
            'destination'   => 'required|url|max:2000',
            'status'        => 'required|in:active,inactive',
            'redirect_type' => 'required|in:301,302',
            'expires_at'    => 'nullable|date|after:today',
        ]);

        return [
            'label'         => $request->filled('label') ? strip_tags(trim($request->input('label'))) : null,
            'slug'          => trim($request->input('slug')),
            'destination'   => trim($request->input('destination')),
            'status'        => $request->input('status'),
            'redirect_type' => (int) $request->input('redirect_type'),
            'expires_at'    => $request->filled('expires_at') ? $request->input('expires_at') : null,
        ];
    }
}
