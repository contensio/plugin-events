<?php

/**
 * Events - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Events\Support;

use Contensio\Support\PluginOptions;

class EventsConfig
{
    private const PLUGIN = 'contensio/plugin-events';

    public static function all(): array
    {
        return PluginOptions::get(self::PLUGIN) ?? [];
    }

    public static function pageTitle(): string
    {
        return self::all()['page_title'] ?? 'Events';
    }

    public static function pageSlug(): string
    {
        return self::all()['page_slug'] ?? 'events';
    }

    public static function perPage(): int
    {
        return (int) (self::all()['per_page'] ?? 12);
    }

    public static function widgetCount(): int
    {
        return (int) (self::all()['widget_count'] ?? 5);
    }

    public static function save(array $data): void
    {
        PluginOptions::save(self::PLUGIN, $data);
    }
}
