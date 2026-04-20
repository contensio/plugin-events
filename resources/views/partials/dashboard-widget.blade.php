{{-- Admin dashboard widget: upcoming events mini-list --}}
@php
    try {
        $upcomingEvents = \Contensio\Events\Models\Event::upcoming()->limit(5)->get();
        $totalUpcoming  = \Contensio\Events\Models\Event::upcoming()->count();
    } catch (\Throwable) {
        $upcomingEvents = collect();
        $totalUpcoming  = 0;
    }
@endphp

@if($upcomingEvents->isNotEmpty())
<div class="bg-white border border-gray-200 rounded-xl p-5">
    <div class="flex items-center justify-between mb-3">
        <h3 class="text-sm font-semibold text-gray-900 flex items-center gap-2">
            <i class="bi bi-calendar-event text-gray-400"></i>
            Upcoming Events
        </h3>
        <a href="{{ route('contensio-events.events.index') }}"
           class="text-xs text-ember-500 hover:text-ember-600">Manage</a>
    </div>

    <div class="space-y-2">
        @foreach($upcomingEvents as $event)
        <div class="flex items-center gap-3 py-1.5 border-b border-gray-50 last:border-0">
            @if($event->start_date)
            <div class="flex-shrink-0 w-9 text-center bg-amber-50 border border-amber-100 rounded-lg py-1">
                <div class="text-xs font-bold text-amber-700 leading-none">{{ $event->start_date->format('M') }}</div>
                <div class="text-base font-extrabold text-gray-900 leading-tight">{{ $event->start_date->format('j') }}</div>
            </div>
            @endif
            <div class="min-w-0 flex-1">
                <div class="text-sm font-medium text-gray-900 truncate">{{ $event->title }}</div>
                <div class="text-xs text-gray-400">
                    @if($event->start_time){{ $event->timeRange() }}@endif
                    @if($event->location || $event->is_online)
                        @if($event->start_time) &middot; @endif
                        {{ $event->is_online ? 'Online' : $event->location }}
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($totalUpcoming > 5)
    <div class="mt-3 text-xs text-gray-400 text-center">
        +{{ $totalUpcoming - 5 }} more upcoming
    </div>
    @endif
</div>
@endif
