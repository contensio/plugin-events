<?php

/**
 * Events - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Events;

use Contensio\Support\Hook;
use Illuminate\Support\ServiceProvider;

class EventsServiceProvider extends ServiceProvider
{
    protected string $ns = 'contensio-events';

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', $this->ns);
        $this->loadTranslationsFrom(__DIR__ . '/../lang', $this->ns);
        $this->loadRoutesFrom(__DIR__ . '/../routes/admin.php');
        $this->loadRoutesFrom(__DIR__ . '/../routes/public.php');

        // Admin dashboard widget - upcoming events mini-list
        Hook::add('contensio/admin/dashboard-widgets', function () {
            return view($this->ns . '::partials.dashboard-widget')->render();
        });

        // Settings hub card
        Hook::add('contensio/admin/settings-cards', function () {
            return view($this->ns . '::partials.settings-hub-card')->render();
        });
    }
}
