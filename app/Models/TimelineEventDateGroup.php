<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class TimelineEventDateGroup extends Model
{
    use HasUuids;

    protected $table = 'timeline_event_date_groups';

    protected $fillable = [
        'track_id',
        'name',
        'description',
        'color',
        'index',
    ];

    public function track()
    {
        return $this->belongsTo(TimelineTrack::class, 'track_id');
    }

    public function dates()
    {
        return $this->hasMany(TimelineEventDate::class, 'date_group_id');
    }
}