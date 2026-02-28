<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class TimelineEvent extends Model
{
    use HasUuids;

    protected $fillable = [
        'track_id',
        'primary_tag_id',
        'title',
        'body',
    ];

    public function track()
    {
        return $this->belongsTo(TimelineTrack::class, 'track_id');
    }

    public function primaryTag()
    {
        return $this->belongsTo(TimelineTag::class, 'primary_tag_id');
    }

    public function tags()
    {
        return $this->belongsToMany(
            TimelineTag::class,
            'timeline_event_tag'
        );
    }

    public function dates()
    {
        return $this->hasMany(TimelineEventDate::class, 'event_id');
    }
}