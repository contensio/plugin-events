<?php

/**
 * Events - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Events\Models;

use Contensio\Models\PluginEntry;
use Carbon\Carbon;

/**
 * An event stored in contensio_plugin_entries.
 *
 * Column mapping:
 *   title      -> event title
 *   slug       -> URL slug
 *   content    -> event description
 *   status     -> draft | published | canceled
 *   sort_order -> manual sort
 *   data       -> {
 *       start_date, start_time, end_date, end_time,
 *       location, location_url, cover_image_url,
 *       external_url, is_online, is_featured
 *   }
 */
class Event extends PluginEntry
{
    const PLUGIN = 'contensio/plugin-events';

    const STATUS_DRAFT     = 'draft';
    const STATUS_PUBLISHED = 'published';
    const STATUS_CANCELED  = 'canceled';

    protected $attributes = [
        'plugin' => 'contensio/plugin-events',
        'type'   => 'event',
        'status' => 'draft',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('events', fn ($q) => $q
            ->where('plugin', 'contensio/plugin-events')
            ->where('type', 'event')
        );
    }

    /* ── Virtual attributes ────────────────────────────────────────────── */

    public function getStartDateAttribute(): ?Carbon
    {
        $v = $this->data['start_date'] ?? null;
        return $v ? Carbon::parse($v) : null;
    }
    public function setStartDateAttribute(mixed $v): void
    {
        $this->setDataField('start_date', $v ? Carbon::parse($v)->toDateString() : null);
    }

    public function getStartTimeAttribute(): ?string        { return $this->data['start_time'] ?? null; }
    public function setStartTimeAttribute(?string $v): void { $this->setDataField('start_time', $v); }

    public function getEndDateAttribute(): ?Carbon
    {
        $v = $this->data['end_date'] ?? null;
        return $v ? Carbon::parse($v) : null;
    }
    public function setEndDateAttribute(mixed $v): void
    {
        $this->setDataField('end_date', $v ? Carbon::parse($v)->toDateString() : null);
    }

    public function getEndTimeAttribute(): ?string          { return $this->data['end_time'] ?? null; }
    public function setEndTimeAttribute(?string $v): void   { $this->setDataField('end_time', $v); }

    public function getLocationAttribute(): ?string         { return $this->data['location'] ?? null; }
    public function setLocationAttribute(?string $v): void  { $this->setDataField('location', $v); }

    public function getLocationUrlAttribute(): ?string      { return $this->data['location_url'] ?? null; }
    public function setLocationUrlAttribute(?string $v): void { $this->setDataField('location_url', $v); }

    public function getCoverImageUrlAttribute(): ?string    { return $this->data['cover_image_url'] ?? null; }
    public function setCoverImageUrlAttribute(?string $v): void { $this->setDataField('cover_image_url', $v); }

    public function getExternalUrlAttribute(): ?string      { return $this->data['external_url'] ?? null; }
    public function setExternalUrlAttribute(?string $v): void { $this->setDataField('external_url', $v); }

    public function getIsOnlineAttribute(): bool            { return (bool) ($this->data['is_online'] ?? false); }
    public function setIsOnlineAttribute(bool $v): void     { $this->setDataField('is_online', $v); }

    public function getIsFeaturedAttribute(): bool          { return (bool) ($this->data['is_featured'] ?? false); }
    public function setIsFeaturedAttribute(bool $v): void   { $this->setDataField('is_featured', $v); }

    /* ── Scopes ────────────────────────────────────────────────────────── */

    public function scopePublished($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeUpcoming($query)
    {
        return $query
            ->published()
            ->where('data->start_date', '>=', now()->toDateString())
            ->orderBy('data->start_date', 'asc');
    }

    public function scopePast($query)
    {
        return $query
            ->published()
            ->where('data->start_date', '<', now()->toDateString())
            ->orderBy('data->start_date', 'desc');
    }

    public function scopeFeatured($query)
    {
        return $query->whereJsonContains('data->is_featured', true);
    }

    /* ── Helpers ───────────────────────────────────────────────────────── */

    public function isUpcoming(): bool
    {
        return $this->start_date !== null && $this->start_date->isFuture();
    }

    public function isToday(): bool
    {
        return $this->start_date !== null && $this->start_date->isToday();
    }

    public function isPast(): bool
    {
        return $this->start_date !== null && $this->start_date->isPast() && ! $this->isToday();
    }

    public function isMultiDay(): bool
    {
        return $this->end_date !== null
            && $this->start_date !== null
            && ! $this->start_date->isSameDay($this->end_date);
    }

    /** Human-friendly date range: "Apr 25" or "Apr 25 - Apr 28" */
    public function dateRange(): string
    {
        if (! $this->start_date) {
            return '';
        }
        $start = $this->start_date->format('M j, Y');
        if ($this->end_date && ! $this->start_date->isSameDay($this->end_date)) {
            $end = $this->end_date->format('M j, Y');
            return $start . ' - ' . $end;
        }
        return $start;
    }

    /** Human-friendly time range: "14:00" or "14:00 - 16:00" */
    public function timeRange(): string
    {
        if (! $this->start_time) {
            return '';
        }
        $start = substr($this->start_time, 0, 5);
        if ($this->end_time) {
            return $start . ' - ' . substr($this->end_time, 0, 5);
        }
        return $start;
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_PUBLISHED => 'bg-green-50 text-green-700 border border-green-200',
            self::STATUS_CANCELED  => 'bg-red-50 text-red-600 border border-red-200',
            default                => 'bg-gray-100 text-gray-500 border border-gray-200',
        };
    }

    public function when(): string
    {
        if (! $this->start_date) {
            return 'TBD';
        }
        $date = $this->dateRange();
        $time = $this->timeRange();
        return $time ? $date . ' at ' . $time : $date;
    }

    /* ── Private ───────────────────────────────────────────────────────── */

    private function setDataField(string $key, mixed $value): void
    {
        $data = $this->data ?? [];
        $data[$key] = $value;
        $this->attributes['data'] = json_encode($data);
    }
}
