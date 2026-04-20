<?php

/**
 * Events - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Events\Http\Controllers\Admin;

use Contensio\Events\Support\EventsConfig;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = EventsConfig::all();
        return view('contensio-events::admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'page_title'   => 'nullable|string|max:200',
            'page_slug'    => 'nullable|string|max:100|regex:/^[a-z0-9\-]+$/',
            'per_page'     => 'nullable|integer|min:4|max:100',
            'widget_count' => 'nullable|integer|min:1|max:20',
        ]);

        EventsConfig::save([
            'page_title'   => strip_tags(trim($request->input('page_title', 'Events'))),
            'page_slug'    => trim($request->input('page_slug', 'events')) ?: 'events',
            'per_page'     => (int) $request->input('per_page', 12),
            'widget_count' => (int) $request->input('widget_count', 5),
        ]);

        return back()->with('success', 'Settings saved.');
    }
}
