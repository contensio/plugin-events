@extends('contensio::admin.layout')
@section('title', 'Events - Settings')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('contensio-events.events.index') }}"
       class="text-gray-400 hover:text-gray-600 transition-colors"><i class="bi bi-arrow-left text-lg"></i></a>
    <h1 class="text-xl font-semibold text-gray-900">Events - Settings</h1>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
@endif

<form action="{{ route('contensio-events.settings.update') }}" method="POST" class="max-w-2xl space-y-6">
    @csrf

    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
        <h2 class="text-base font-semibold text-gray-900 flex items-center gap-2">
            <i class="bi bi-sliders text-gray-400"></i>
            General
        </h2>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                {{ __('contensio-events::contensio-events.settings.page_title') }}
            </label>
            <input type="text" name="page_title" maxlength="200"
                   value="{{ old('page_title', $settings['page_title'] ?? 'Events') }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                {{ __('contensio-events::contensio-events.settings.page_slug') }}
            </label>
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-400">{{ url('/') }}/</span>
                <input type="text" name="page_slug" maxlength="100"
                       value="{{ old('page_slug', $settings['page_slug'] ?? 'events') }}"
                       class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-ember-400 focus:border-transparent">
            </div>
            <p class="mt-1 text-xs text-gray-400">{{ __('contensio-events::contensio-events.settings.page_slug_hint') }}</p>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    {{ __('contensio-events::contensio-events.settings.per_page') }}
                </label>
                <input type="number" name="per_page" min="4" max="100"
                       value="{{ old('per_page', $settings['per_page'] ?? 12) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    {{ __('contensio-events::contensio-events.settings.widget_count') }}
                </label>
                <input type="number" name="widget_count" min="1" max="20"
                       value="{{ old('widget_count', $settings['widget_count'] ?? 5) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                <p class="mt-1 text-xs text-gray-400">{{ __('contensio-events::contensio-events.settings.widget_count_hint') }}</p>
            </div>
        </div>
    </div>

    <button type="submit"
            class="px-5 py-2.5 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">
        Save Settings
    </button>
</form>
@endsection
