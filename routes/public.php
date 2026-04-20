<?php

use Contensio\Events\Http\Controllers\Frontend\EventsController;
use Contensio\Events\Support\EventsConfig;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    $slug = EventsConfig::pageSlug();

    Route::get('/' . $slug,             [EventsController::class, 'index'])->name('contensio-events.public.index');
    Route::get('/' . $slug . '/{slug}', [EventsController::class, 'show']) ->name('contensio-events.public.show');
});
