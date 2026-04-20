@extends(config('contensio-events.public_layout', 'contensio::public.layout'))
@section('title', $title)

@section('content')
<div class="contensio-events-page">

    <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:2rem;">
        <div>
            <h1 style="font-size:1.875rem;font-weight:800;color:#111827;margin:0 0 .25rem;">{{ $title }}</h1>
            <p style="color:#6b7280;font-size:.9375rem;margin:0;">
                {{ $events->total() }} {{ $events->total() === 1 ? 'event' : 'events' }}
            </p>
        </div>

        {{-- Upcoming / Past toggle --}}
        <div style="display:flex;gap:.375rem;background:#f3f4f6;border-radius:8px;padding:.25rem;">
            <a href="{{ route('contensio-events.public.index', ['view' => 'upcoming', 'search' => $search]) }}"
               style="padding:.375rem .875rem;border-radius:6px;font-size:.875rem;font-weight:500;text-decoration:none;{{ $view === 'upcoming' ? 'background:#fff;color:#111827;box-shadow:0 1px 3px rgba(0,0,0,.08);' : 'color:#6b7280;' }}">
                Upcoming <span style="font-size:.75rem;color:#9ca3af;">{{ $upcomingCount }}</span>
            </a>
            <a href="{{ route('contensio-events.public.index', ['view' => 'past', 'search' => $search]) }}"
               style="padding:.375rem .875rem;border-radius:6px;font-size:.875rem;font-weight:500;text-decoration:none;{{ $view === 'past' ? 'background:#fff;color:#111827;box-shadow:0 1px 3px rgba(0,0,0,.08);' : 'color:#6b7280;' }}">
                Past <span style="font-size:.75rem;color:#9ca3af;">{{ $pastCount }}</span>
            </a>
        </div>
    </div>

    {{-- Search --}}
    <form method="GET" style="display:flex;gap:.75rem;margin-bottom:1.5rem;">
        <input type="hidden" name="view" value="{{ $view }}">
        <input type="text" name="search" value="{{ $search }}"
               placeholder="{{ __('contensio-events::contensio-events.public.search_placeholder') }}"
               style="flex:1;border:1px solid #d1d5db;border-radius:8px;padding:.5rem .875rem;font-size:.9375rem;">
        <button type="submit"
                style="padding:.5rem 1.25rem;background:#f97316;color:#fff;border:none;border-radius:8px;font-size:.9375rem;font-weight:600;cursor:pointer;">
            Search
        </button>
        @if($search)
            <a href="{{ route('contensio-events.public.index', ['view' => $view]) }}"
               style="padding:.5rem 1rem;border:1px solid #e5e7eb;color:#374151;border-radius:8px;font-size:.9375rem;text-decoration:none;">
                Clear
            </a>
        @endif
    </form>

    {{-- Events grid --}}
    @if($events->isEmpty())
        <div style="text-align:center;padding:4rem 1rem;color:#9ca3af;">
            <div style="font-size:3rem;margin-bottom:.75rem;">&#128197;</div>
            {{ __('contensio-events::contensio-events.public.no_events') }}
        </div>
    @else
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:1.5rem;">
            @foreach($events as $event)
            <a href="{{ route('contensio-events.public.show', $event->slug) }}"
               style="display:flex;flex-direction:column;border:1px solid {{ $event->is_featured ? '#f97316' : '#e5e7eb' }};border-radius:12px;overflow:hidden;background:#fff;text-decoration:none;transition:box-shadow .15s;"
               onmouseover="this.style.boxShadow='0 4px 16px rgba(0,0,0,.1)'"
               onmouseout="this.style.boxShadow='none'">

                @if($event->cover_image_url)
                <div style="height:160px;overflow:hidden;background:#f3f4f6;">
                    <img src="{{ $event->cover_image_url }}" alt="{{ $event->title }}"
                         style="width:100%;height:100%;object-fit:cover;">
                </div>
                @endif

                <div style="padding:1.25rem;flex:1;display:flex;flex-direction:column;">
                    {{-- Date badge --}}
                    <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.75rem;flex-wrap:wrap;">
                        @if($event->start_date)
                        <span style="font-size:.75rem;font-weight:700;padding:.25rem .625rem;border-radius:6px;background:#fff7ed;color:#c2410c;border:1px solid #fed7aa;">
                            {{ $event->start_date->format('M j') }}
                            @if($event->isMultiDay()) - {{ $event->end_date->format('M j') }}@endif
                        </span>
                        @endif
                        @if($event->start_time)
                        <span style="font-size:.75rem;color:#9ca3af;">{{ $event->timeRange() }}</span>
                        @endif
                        @if($event->is_online)
                        <span style="font-size:.75rem;font-weight:600;padding:.2rem .5rem;border-radius:99px;background:#f0fdfa;border:1px solid #99f6e4;color:#0f766e;">Online</span>
                        @endif
                        @if($event->status === 'canceled')
                        <span style="font-size:.75rem;font-weight:600;padding:.2rem .5rem;border-radius:99px;background:#fef2f2;border:1px solid #fecaca;color:#dc2626;">Canceled</span>
                        @endif
                    </div>

                    <h2 style="font-size:1rem;font-weight:700;color:#111827;margin:0 0 .375rem;line-height:1.4;">
                        {{ $event->title }}
                    </h2>

                    @if($event->location)
                    <p style="font-size:.875rem;color:#6b7280;margin:0 0 .75rem;display:flex;align-items:center;gap:.375rem;">
                        <i class="bi bi-geo-alt"></i> {{ $event->location }}
                    </p>
                    @endif

                    @if($event->content)
                    <p style="font-size:.875rem;color:#6b7280;margin:0;flex:1;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;">
                        {{ strip_tags($event->content) }}
                    </p>
                    @endif
                </div>
            </a>
            @endforeach
        </div>

        @if($events->hasPages())
            <div style="margin-top:2rem;">{{ $events->links() }}</div>
        @endif
    @endif

</div>
@endsection
