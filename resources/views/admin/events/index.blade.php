@extends('contensio::admin.layout')
@section('title', __('contensio-events::contensio-events.admin.title'))

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-semibold text-gray-900">
        {{ __('contensio-events::contensio-events.admin.title') }}
    </h1>
    <div class="flex items-center gap-2">
        <a href="{{ route('contensio-events.settings.index') }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
            <i class="bi bi-gear"></i> Settings
        </a>
        <a href="{{ route('contensio-events.events.create') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">
            <i class="bi bi-plus-lg"></i> {{ __('contensio-events::contensio-events.admin.add_event') }}
        </a>
    </div>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
@endif

{{-- Tabs --}}
<div class="flex gap-1 mb-4 border-b border-gray-200">
    @foreach([
        ['upcoming', 'Upcoming', $counts['upcoming']],
        ['past',     'Past',     $counts['past']],
        ['draft',    'Draft',    $counts['draft']],
        ['canceled', 'Canceled', $counts['canceled']],
    ] as [$key, $label, $count])
    <a href="{{ route('contensio-events.events.index', ['tab' => $key, 'search' => $search]) }}"
       class="px-4 py-2 text-sm font-medium border-b-2 -mb-px transition-colors {{ $tab === $key ? 'border-ember-500 text-ember-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
        {{ $label }}
        <span class="ml-1 text-xs {{ $tab === $key ? 'text-ember-500' : 'text-gray-400' }}">{{ $count }}</span>
    </a>
    @endforeach
</div>

{{-- Search --}}
<form method="GET" action="{{ route('contensio-events.events.index') }}" class="flex gap-3 mb-4">
    <input type="hidden" name="tab" value="{{ $tab }}">
    <input type="text" name="search" value="{{ $search }}"
           placeholder="{{ __('contensio-events::contensio-events.admin.search_placeholder') }}"
           class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
    <button type="submit"
            class="px-4 py-2 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">
        Search
    </button>
    @if($search)
        <a href="{{ route('contensio-events.events.index', ['tab' => $tab]) }}"
           class="px-3 py-2 border border-gray-300 text-gray-600 text-sm rounded-lg hover:bg-gray-50 transition-colors">Clear</a>
    @endif
</form>

<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
    @if($events->isEmpty())
        <div class="px-6 py-16 text-center text-gray-400">
            <i class="bi bi-calendar-event text-4xl block mb-3"></i>
            {{ __('contensio-events::contensio-events.admin.no_events') }}
        </div>
    @else
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Event</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Date</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Location</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($events as $event)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <div class="font-medium text-gray-900 flex items-center gap-1.5">
                            @if($event->is_featured)
                                <i class="bi bi-star-fill text-amber-400 text-xs"></i>
                            @endif
                            {{ $event->title }}
                        </div>
                        @if($event->is_online)
                            <div class="text-xs text-teal-600 mt-0.5"><i class="bi bi-camera-video"></i> Online</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-700 text-xs whitespace-nowrap">
                        <div>{{ $event->start_date?->format('M j, Y') ?? 'TBD' }}</div>
                        @if($event->start_time)
                            <div class="text-gray-400">{{ $event->timeRange() }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-xs">
                        @if($event->location)
                            @if($event->location_url)
                                <a href="{{ $event->location_url }}" target="_blank" rel="noopener"
                                   class="hover:text-ember-500 underline decoration-dotted">{{ $event->location }}</a>
                            @else
                                {{ $event->location }}
                            @endif
                        @else
                            <span class="text-gray-300">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $event->statusBadgeClass() }}">
                            {{ ucfirst($event->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('contensio-events.events.edit', $event->id) }}"
                               class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                Edit
                            </a>
                            @if($event->status === 'draft')
                            <form action="{{ route('contensio-events.events.publish', $event->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-green-600 border border-green-200 rounded-lg hover:bg-green-50 transition-colors">
                                    Publish
                                </button>
                            </form>
                            @elseif($event->status === 'published')
                            <form action="{{ route('contensio-events.events.cancel', $event->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-amber-600 border border-amber-200 rounded-lg hover:bg-amber-50 transition-colors">
                                    Cancel
                                </button>
                            </form>
                            @endif
                            <form action="{{ route('contensio-events.events.destroy', $event->id) }}" method="POST"
                                  onsubmit="return confirm('Delete this event?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center px-2 py-1.5 text-xs text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition-colors">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($events->hasPages())
            <div class="px-4 py-3 border-t border-gray-100">{{ $events->links() }}</div>
        @endif
    @endif
</div>
@endsection
