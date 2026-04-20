{{--
    Upcoming events partial - embed in any theme template.

    Usage:
        @include('contensio-events::partials.upcoming-events')
        @include('contensio-events::partials.upcoming-events', ['limit' => 3, 'title' => 'What\'s On'])
--}}
@php
    $limit = isset($limit) ? (int) $limit : \Contensio\Events\Support\EventsConfig::widgetCount();
    $title = $title ?? __('contensio-events::contensio-events.public.upcoming_title');
    try {
        $upcomingEvents = \Contensio\Events\Models\Event::upcoming()->limit($limit)->get();
    } catch (\Throwable) {
        $upcomingEvents = collect();
    }
@endphp

@if($upcomingEvents->isNotEmpty())
<div class="contensio-upcoming-events">
    @if($title)
    <h3 style="font-size:1rem;font-weight:700;color:#111827;margin:0 0 1rem;">{{ $title }}</h3>
    @endif

    <div style="display:flex;flex-direction:column;gap:.75rem;">
        @foreach($upcomingEvents as $event)
        <a href="{{ route('contensio-events.public.show', $event->slug) }}"
           style="display:flex;gap:.875rem;align-items:flex-start;text-decoration:none;padding:.75rem;border:1px solid #f3f4f6;border-radius:10px;background:#fff;transition:border-color .15s;"
           onmouseover="this.style.borderColor='#f97316'" onmouseout="this.style.borderColor='#f3f4f6'">

            {{-- Date block --}}
            @if($event->start_date)
            <div style="flex-shrink:0;width:44px;text-align:center;background:#fff7ed;border-radius:8px;padding:.375rem .25rem;border:1px solid #fed7aa;">
                <div style="font-size:.6875rem;font-weight:700;text-transform:uppercase;color:#c2410c;letter-spacing:.04em;">
                    {{ $event->start_date->format('M') }}
                </div>
                <div style="font-size:1.25rem;font-weight:800;color:#111827;line-height:1;">
                    {{ $event->start_date->format('j') }}
                </div>
            </div>
            @endif

            <div style="min-width:0;">
                <div style="font-size:.9rem;font-weight:600;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    {{ $event->title }}
                </div>
                <div style="font-size:.8125rem;color:#9ca3af;margin-top:.125rem;">
                    @if($event->start_time){{ $event->timeRange() }} - @endif{{ $event->is_online ? 'Online' : $event->location }}
                </div>
            </div>
        </a>
        @endforeach
    </div>

    <div style="margin-top:1rem;">
        <a href="{{ route('contensio-events.public.index') }}"
           style="font-size:.875rem;color:#f97316;text-decoration:none;font-weight:500;">
            {{ __('contensio-events::contensio-events.public.view_all') }} &rarr;
        </a>
    </div>
</div>
@endif
