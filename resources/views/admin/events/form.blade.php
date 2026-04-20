@extends('contensio::admin.layout')
@section('title', $event->exists ? 'Edit Event' : 'New Event')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('contensio-events.events.index') }}"
       class="text-gray-400 hover:text-gray-600 transition-colors">
        <i class="bi bi-arrow-left text-lg"></i>
    </a>
    <h1 class="text-xl font-semibold text-gray-900">
        {{ $event->exists ? 'Edit Event' : 'New Event' }}
    </h1>
</div>

@if($errors->any())
    <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<form action="{{ $event->exists ? route('contensio-events.events.update', $event->id) : route('contensio-events.events.store') }}"
      method="POST">
    @csrf
    @if($event->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Main --}}
        <div class="lg:col-span-2 space-y-5">
            <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('contensio-events::contensio-events.field.title') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" value="{{ old('title', $event->title) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('contensio-events::contensio-events.field.slug') }}
                    </label>
                    <input type="text" name="slug" value="{{ old('slug', $event->slug) }}"
                           placeholder="auto-generated"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('contensio-events::contensio-events.field.description') }}
                    </label>
                    <textarea name="content" rows="10"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">{{ old('content', $event->content) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('contensio-events::contensio-events.field.cover_image_url') }}
                    </label>
                    <input type="url" name="cover_image_url"
                           value="{{ old('cover_image_url', $event->cover_image_url) }}"
                           placeholder="https://..."
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                </div>

            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-5">

            {{-- Status --}}
            <div class="bg-white border border-gray-200 rounded-xl p-5 space-y-4">
                <h3 class="text-sm font-semibold text-gray-900">Status</h3>
                <select name="status"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                    <option value="draft"     {{ old('status', $event->status) === 'draft'     ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ old('status', $event->status) === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="canceled"  {{ old('status', $event->status) === 'canceled'  ? 'selected' : '' }}>Canceled</option>
                </select>

                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1"
                           {{ old('is_featured', $event->is_featured) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-ember-500 focus:ring-ember-400">
                    <span class="text-sm text-gray-700">{{ __('contensio-events::contensio-events.field.is_featured') }}</span>
                </label>
            </div>

            {{-- Date & Time --}}
            <div class="bg-white border border-gray-200 rounded-xl p-5 space-y-4">
                <h3 class="text-sm font-semibold text-gray-900">Date &amp; Time</h3>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('contensio-events::contensio-events.field.start_date') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="start_date"
                               value="{{ old('start_date', $event->start_date?->toDateString()) }}" required
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('contensio-events::contensio-events.field.start_time') }}
                        </label>
                        <input type="time" name="start_time"
                               value="{{ old('start_time', $event->start_time) }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('contensio-events::contensio-events.field.end_date') }}
                        </label>
                        <input type="date" name="end_date"
                               value="{{ old('end_date', $event->end_date?->toDateString()) }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('contensio-events::contensio-events.field.end_time') }}
                        </label>
                        <input type="time" name="end_time"
                               value="{{ old('end_time', $event->end_time) }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                    </div>
                </div>
            </div>

            {{-- Location --}}
            <div class="bg-white border border-gray-200 rounded-xl p-5 space-y-4">
                <h3 class="text-sm font-semibold text-gray-900">Location</h3>

                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_online" value="1"
                           {{ old('is_online', $event->is_online) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-ember-500 focus:ring-ember-400">
                    <span class="text-sm text-gray-700">{{ __('contensio-events::contensio-events.field.is_online') }}</span>
                </label>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('contensio-events::contensio-events.field.location') }}
                    </label>
                    <input type="text" name="location" value="{{ old('location', $event->location) }}"
                           placeholder="e.g. New York, NY or Conference Hall B"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('contensio-events::contensio-events.field.location_url') }}
                    </label>
                    <input type="url" name="location_url" value="{{ old('location_url', $event->location_url) }}"
                           placeholder="https://maps.google.com/..."
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                    <p class="mt-1 text-xs text-gray-400">{{ __('contensio-events::contensio-events.field.location_url_hint') }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('contensio-events::contensio-events.field.external_url') }}
                    </label>
                    <input type="url" name="external_url" value="{{ old('external_url', $event->external_url) }}"
                           placeholder="https://..."
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                    <p class="mt-1 text-xs text-gray-400">{{ __('contensio-events::contensio-events.field.external_url_hint') }}</p>
                </div>
            </div>

            <button type="submit"
                    class="w-full px-4 py-2.5 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">
                {{ $event->exists ? 'Save Changes' : 'Create Event' }}
            </button>
        </div>
    </div>
</form>
@endsection
