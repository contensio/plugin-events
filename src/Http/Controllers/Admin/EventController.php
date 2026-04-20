<?php

/**
 * Events - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Events\Http\Controllers\Admin;

use Contensio\Events\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $tab    = $request->query('tab', 'upcoming');
        $search = $request->query('search');

        $query = Event::query()
            ->when($search, fn ($q) => $q->where('title', 'like', '%' . $search . '%'));

        $events = match ($tab) {
            'past'     => (clone $query)->past(),
            'draft'    => (clone $query)->where('status', Event::STATUS_DRAFT)->latest(),
            'canceled' => (clone $query)->where('status', Event::STATUS_CANCELED)->latest(),
            default    => (clone $query)
                ->published()
                ->orderBy('data->start_date', 'asc'),
        };

        $events = $events->paginate(30)->withQueryString();

        $counts = [
            'upcoming' => Event::published()->where('data->start_date', '>=', now()->toDateString())->count(),
            'past'     => Event::published()->where('data->start_date', '<', now()->toDateString())->count(),
            'draft'    => Event::where('status', Event::STATUS_DRAFT)->count(),
            'canceled' => Event::where('status', Event::STATUS_CANCELED)->count(),
        ];

        return view('contensio-events::admin.events.index', compact('events', 'tab', 'search', 'counts'));
    }

    public function create()
    {
        return view('contensio-events::admin.events.form', ['event' => new Event]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $event = new Event;
        $this->fill($event, $data);
        $event->save();

        return redirect()->route('contensio-events.events.index')->with('success', 'Event created.');
    }

    public function edit(int $id)
    {
        $event = Event::findOrFail($id);
        return view('contensio-events::admin.events.form', compact('event'));
    }

    public function update(Request $request, int $id)
    {
        $event = Event::findOrFail($id);
        $data  = $this->validated($request);
        $this->fill($event, $data);
        $event->save();

        return redirect()->route('contensio-events.events.index')->with('success', 'Event updated.');
    }

    public function destroy(int $id)
    {
        Event::findOrFail($id)->delete();
        return back()->with('success', 'Event deleted.');
    }

    public function cancel(int $id)
    {
        Event::findOrFail($id)->update(['status' => Event::STATUS_CANCELED]);
        return back()->with('success', 'Event marked as canceled.');
    }

    public function publish(int $id)
    {
        Event::findOrFail($id)->update(['status' => Event::STATUS_PUBLISHED]);
        return back()->with('success', 'Event published.');
    }

    /* ── Private helpers ─────────────────────────────────────────────── */

    private function validated(Request $request): array
    {
        $request->validate([
            'title'           => 'required|string|max:200',
            'slug'            => 'nullable|string|max:200',
            'content'         => 'nullable|string',
            'status'          => 'required|in:draft,published,canceled',
            'start_date'      => 'required|date',
            'start_time'      => 'nullable|date_format:H:i',
            'end_date'        => 'nullable|date|after_or_equal:start_date',
            'end_time'        => 'nullable|date_format:H:i',
            'location'        => 'nullable|string|max:300',
            'location_url'    => 'nullable|url|max:500',
            'cover_image_url' => 'nullable|url|max:500',
            'external_url'    => 'nullable|url|max:500',
            'is_online'       => 'nullable|boolean',
            'is_featured'     => 'nullable|boolean',
        ]);

        return [
            'title'           => strip_tags(trim($request->input('title'))),
            'slug'            => $request->filled('slug') ? Str::slug(trim($request->input('slug'))) : null,
            'content'         => $request->filled('content') ? trim($request->input('content')) : null,
            'status'          => $request->input('status'),
            'start_date'      => $request->input('start_date'),
            'start_time'      => $request->filled('start_time') ? $request->input('start_time') : null,
            'end_date'        => $request->filled('end_date') ? $request->input('end_date') : null,
            'end_time'        => $request->filled('end_time') ? $request->input('end_time') : null,
            'location'        => $request->filled('location')        ? strip_tags(trim($request->input('location')))        : null,
            'location_url'    => $request->filled('location_url')    ? trim($request->input('location_url'))                : null,
            'cover_image_url' => $request->filled('cover_image_url') ? trim($request->input('cover_image_url'))             : null,
            'external_url'    => $request->filled('external_url')    ? trim($request->input('external_url'))                : null,
            'is_online'       => (bool) $request->input('is_online'),
            'is_featured'     => (bool) $request->input('is_featured'),
        ];
    }

    private function fill(Event $event, array $data): void
    {
        $event->title          = $data['title'];
        $event->slug           = $data['slug'] ?: Str::slug($data['title']);
        $event->content        = $data['content'];
        $event->status         = $data['status'];
        $event->start_date     = $data['start_date'];
        $event->start_time     = $data['start_time'];
        $event->end_date       = $data['end_date'];
        $event->end_time       = $data['end_time'];
        $event->location       = $data['location'];
        $event->location_url   = $data['location_url'];
        $event->cover_image_url = $data['cover_image_url'];
        $event->external_url   = $data['external_url'];
        $event->is_online      = $data['is_online'];
        $event->is_featured    = $data['is_featured'];
    }
}
