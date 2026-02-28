<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class TimelineEventDate extends Model
{
    use HasUuids;

    protected $table = 'timeline_event_dates';

    protected $fillable = [
        'event_id',
        'date_group_id',
        'year',
        'month',
        'day',
    ];

    public function event()
    {
        return $this->belongsTo(TimelineEvent::class, 'event_id');
    }

    public function dateGroup()
    {
        return $this->belongsTo(TimelineEventDateGroup::class, 'date_group_id');
    }
}