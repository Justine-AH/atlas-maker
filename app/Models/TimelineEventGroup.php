<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class TimelineEventGroup extends Model
{
    use HasUuids;

    protected $fillable = [
        'track_id',
        'parent_id',
        'name',
        'color',
    ];

    public function track()
    {
        return $this->belongsTo(TimelineTrack::class, 'track_id');
    }

    public function parent()
    {
        return $this->belongsTo(TimelineEventGroup::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(TimelineEventGroup::class, 'parent_id');
    }

    public function events()
    {
        return $this->hasMany(TimelineEvent::class, 'group_id');
    }
}