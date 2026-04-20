<?php

/**
 * Events - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Events\Http\Controllers\Frontend;

use Contensio\Events\Models\Event;
use Contensio\Events\Support\EventsConfig;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class EventsController extends Controller
{
    public function index(Request $request)
    {
        $view   = $request->query('view', 'upcoming'); // upcoming | past
        $search = $request->query('search');

        $events = Event::query()
            ->when($search, fn ($q) => $q->where('title', 'like', '%' . $search . '%'));

        $events = $view === 'past'
            ? (clone $events)->past()
            : (clone $events)->upcoming();

        $events = $events->paginate(EventsConfig::perPage())->withQueryString();

        $title        = EventsConfig::pageTitle();
        $upcomingCount = Event::upcoming()->count();
        $pastCount     = Event::past()->count();

        return view('contensio-events::public.index',
            compact('events', 'view', 'search', 'title', 'upcomingCount', 'pastCount'));
    }

    public function show(string $slug)
    {
        $event = Event::published()->where('slug', $slug)->firstOrFail();

        return view('contensio-events::public.show', compact('event'));
    }
}
