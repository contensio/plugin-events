<?php

/**
 * Events - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

return [

    'admin' => [
        'title'              => 'Events',
        'add_event'          => 'Add Event',
        'search_placeholder' => 'Search by event title...',
        'no_events'          => 'No events here yet.',
    ],

    'field' => [
        'title'            => 'Event title',
        'slug'             => 'Slug',
        'description'      => 'Description',
        'start_date'       => 'Start date',
        'start_time'       => 'Start time',
        'end_date'         => 'End date',
        'end_time'         => 'End time',
        'location'         => 'Location',
        'location_url'     => 'Map / directions URL',
        'location_url_hint'=> 'Optional link to Google Maps or a venue page.',
        'cover_image_url'  => 'Cover image URL',
        'external_url'     => 'Registration / website URL',
        'external_url_hint'=> 'Optional link to an external registration page or event website.',
        'is_online'        => 'Online event',
        'is_featured'      => 'Featured',
    ],

    'settings' => [
        'page_title'        => 'Page title',
        'page_slug'         => 'Page URL slug',
        'page_slug_hint'    => 'Lowercase letters, numbers, and hyphens only.',
        'per_page'          => 'Events per page',
        'widget_count'      => 'Upcoming events in widget',
        'widget_count_hint' => 'How many upcoming events to show in the sidebar widget and admin dashboard.',
    ],

    'public' => [
        'all_events'        => 'All events',
        'search_placeholder'=> 'Search events...',
        'no_events'         => 'No events found. Check back soon.',
        'upcoming_title'    => 'Upcoming Events',
        'view_all'          => 'View all events',
        'register'          => 'Register / learn more',
    ],

];
