<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemEventSetting extends Model
{
    protected $fillable = [
        'event_key',
        'event_name',
        'is_active',
        'start_at',
        'end_at',
        'description',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];

    public static function isEventActive(string $eventKey): bool
    {
        $event = self::where('event_key', $eventKey)->first();

        if (!$event || !$event->is_active) {
            return false;
        }

        $now = now();

        if ($event->start_at && $now->lt($event->start_at)) {
            return false;
        }

        if ($event->end_at && $now->gt($event->end_at)) {
            return false;
        }

        return true;
    }
}
