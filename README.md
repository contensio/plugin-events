# Events

Create and manage events with date, time, location, and description. Public events page with upcoming/past toggle, individual event pages, and an upcoming events widget for themes. No booking - just event listings.

## Features

- **Event management** - create, edit, publish, cancel, and delete events
- **Full date range** - start date/time and optional end date/time
- **Location** - text address with optional map/directions URL
- **Online events** - flag events as online with a dedicated indicator
- **Cover images** - optional cover image URL displayed in cards and on the event page
- **External URL** - link to a registration page or external event website
- **Featured events** - visual highlight for important events
- **Public events page** - grid layout with upcoming/past toggle and search
- **Single event page** - full description, date/time block, location, and register button
- **Upcoming events widget** - embeddable partial for themes and sidebars
- **Admin dashboard widget** - shows next 5 upcoming events on the dashboard
- **Configurable URL** - change the public slug (default `/events`) from settings

## Setup

1. Enable the plugin in the admin Plugins panel.
2. Go to **Events > Settings** to configure the page title and URL slug.
3. Add events under **Events**.
4. Link `/events` (or your configured slug) from your navigation.

## Embedding the upcoming events widget

In any Blade template:

```blade
@include('contensio-events::partials.upcoming-events')
```

With options:

```blade
@include('contensio-events::partials.upcoming-events', ['limit' => 3, 'title' => 'What\'s On'])
```

The `limit` parameter defaults to the value set in plugin settings (default: 5).

## License

AGPL-3.0-or-later. See LICENSE file.
