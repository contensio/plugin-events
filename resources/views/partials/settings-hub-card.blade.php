{{-- Settings hub card for Events plugin --}}
@php
    try {
        $upcomingCount = \Contensio\Events\Models\Event::upcoming()->count();
        $totalEvents   = \Contensio\Events\Models\Event::published()->count();
    } catch (\Throwable) {
        $upcomingCount = 0;
        $totalEvents   = 0;
    }
@endphp
<div class="bg-white border border-gray-200 rounded-xl p-5">
    <div class="flex items-center justify-between mb-3">
        <h3 class="text-sm font-semibold text-gray-900 flex items-center gap-2">
            <i class="bi bi-calendar-event text-gray-400"></i>
            Events
        </h3>
        <a href="{{ route('contensio-events.settings.index') }}"
           class="text-xs text-ember-500 hover:text-ember-600">Settings</a>
    </div>
    <div class="grid grid-cols-2 gap-3 mb-3">
        <div>
            <div class="text-xl font-bold text-green-600">{{ $upcomingCount }}</div>
            <div class="text-xs text-gray-500">Upcoming</div>
        </div>
        <div>
            <div class="text-xl font-bold text-gray-900">{{ $totalEvents }}</div>
            <div class="text-xs text-gray-500">Published total</div>
        </div>
    </div>
    <a href="{{ route('contensio-events.events.index') }}"
       class="block w-full px-3 py-1.5 text-xs text-center border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 transition-colors">
        Manage Events
    </a>
</div>
