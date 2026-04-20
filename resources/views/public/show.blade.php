@extends(config('contensio-events.public_layout', 'contensio::public.layout'))
@section('title', $event->title)

@section('content')
<div class="contensio-event-detail" style="max-width:760px;margin:0 auto;">

    <div style="margin-bottom:1.5rem;">
        <a href="{{ route('contensio-events.public.index') }}"
           style="font-size:.9rem;color:#6b7280;text-decoration:none;display:inline-flex;align-items:center;gap:.375rem;">
            <i class="bi bi-arrow-left"></i> {{ __('contensio-events::contensio-events.public.all_events') }}
        </a>
    </div>

    @if($event->cover_image_url)
    <div style="border-radius:14px;overflow:hidden;margin-bottom:1.5rem;height:320px;background:#f3f4f6;">
        <img src="{{ $event->cover_image_url }}" alt="{{ $event->title }}"
             style="width:100%;height:100%;object-fit:cover;">
    </div>
    @endif

    <div style="border:1px solid #e5e7eb;border-radius:14px;overflow:hidden;background:#fff;">

        {{-- Header --}}
        <div style="padding:2rem;border-bottom:1px solid #f3f4f6;">
            @if($event->status === 'canceled')
            <div style="display:inline-block;margin-bottom:.75rem;padding:.25rem .75rem;background:#fef2f2;border:1px solid #fecaca;color:#dc2626;border-radius:6px;font-size:.8125rem;font-weight:600;">
                This event has been canceled
            </div>
            @endif

            <h1 style="font-size:1.75rem;font-weight:800;color:#111827;margin:0 0 1.25rem;">{{ $event->title }}</h1>

            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:1rem;">

                {{-- Date --}}
                @if($event->start_date)
                <div style="display:flex;gap:.75rem;align-items:flex-start;">
                    <div style="width:36px;height:36px;background:#fff7ed;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-calendar3" style="color:#f97316;"></i>
                    </div>
                    <div>
                        <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:.05em;color:#9ca3af;margin-bottom:.125rem;">Date</div>
                        <div style="font-size:.9375rem;font-weight:600;color:#111827;">{{ $event->dateRange() }}</div>
                        @if($event->start_time)
                            <div style="font-size:.875rem;color:#6b7280;">{{ $event->timeRange() }}</div>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Location --}}
                @if($event->location || $event->is_online)
                <div style="display:flex;gap:.75rem;align-items:flex-start;">
                    <div style="width:36px;height:36px;background:#fff7ed;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="{{ $event->is_online ? 'bi bi-camera-video' : 'bi bi-geo-alt' }}" style="color:#f97316;"></i>
                    </div>
                    <div>
                        <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:.05em;color:#9ca3af;margin-bottom:.125rem;">
                            {{ $event->is_online ? 'Format' : 'Location' }}
                        </div>
                        @if($event->is_online)
                            <div style="font-size:.9375rem;font-weight:600;color:#111827;">Online event</div>
                        @endif
                        @if($event->location)
                            @if($event->location_url)
                                <a href="{{ $event->location_url }}" target="_blank" rel="noopener noreferrer"
                                   style="font-size:.9375rem;font-weight:600;color:#f97316;text-decoration:underline;text-decoration-style:dotted;">
                                    {{ $event->location }}
                                </a>
                            @else
                                <div style="font-size:.9375rem;font-weight:600;color:#111827;">{{ $event->location }}</div>
                            @endif
                        @endif
                    </div>
                </div>
                @endif

            </div>
        </div>

        {{-- Register / External link button --}}
        @if($event->external_url && $event->status !== 'canceled')
        <div style="padding:1.25rem 2rem;background:#f9fafb;border-bottom:1px solid #f3f4f6;">
            <a href="{{ $event->external_url }}" target="_blank" rel="noopener noreferrer"
               style="display:inline-block;padding:.6875rem 2rem;background:#f97316;color:#fff;border-radius:8px;font-size:1rem;font-weight:700;text-decoration:none;">
                {{ __('contensio-events::contensio-events.public.register') }}
            </a>
        </div>
        @endif

        {{-- Description --}}
        @if($event->content)
        <div style="padding:2rem;font-size:1rem;line-height:1.75;color:#374151;">
            {!! nl2br(e($event->content)) !!}
        </div>
        @endif

        {{-- Bottom CTA --}}
        @if($event->external_url && $event->status !== 'canceled')
        <div style="padding:1.5rem 2rem;border-top:1px solid #f3f4f6;text-align:center;">
            <a href="{{ $event->external_url }}" target="_blank" rel="noopener noreferrer"
               style="display:inline-block;padding:.6875rem 2.5rem;background:#f97316;color:#fff;border-radius:8px;font-size:1rem;font-weight:700;text-decoration:none;">
                {{ __('contensio-events::contensio-events.public.register') }}
            </a>
        </div>
        @endif

    </div>

</div>
@endsection
