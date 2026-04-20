<?php

use Contensio\Events\Http\Controllers\Admin\EventController;
use Contensio\Events\Http\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;

Route::prefix(config('contensio.route_prefix', 'account'))
    ->middleware(['web', 'contensio.auth', 'contensio.admin'])
    ->name('contensio-events.')
    ->group(function () {

        Route::prefix('events')->name('events.')->group(function () {
            Route::get('/',               [EventController::class, 'index'])   ->name('index');
            Route::get('/create',         [EventController::class, 'create'])  ->name('create');
            Route::post('/',              [EventController::class, 'store'])   ->name('store');
            Route::get('/{id}/edit',      [EventController::class, 'edit'])    ->name('edit');
            Route::put('/{id}',           [EventController::class, 'update'])  ->name('update');
            Route::delete('/{id}',        [EventController::class, 'destroy']) ->name('destroy');
            Route::post('/{id}/cancel',   [EventController::class, 'cancel'])  ->name('cancel');
            Route::post('/{id}/publish',  [EventController::class, 'publish']) ->name('publish');
        });

        Route::prefix('events/settings')->name('settings.')->group(function () {
            Route::get('/',  [SettingsController::class, 'index'])  ->name('index');
            Route::post('/', [SettingsController::class, 'update']) ->name('update');
        });
    });
