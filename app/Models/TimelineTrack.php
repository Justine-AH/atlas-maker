<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class TimelineTrack extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'description',
    ];

    public function groups()
    {
        return $this->hasMany(TimelineEventGroup::class, 'track_id');
    }

    public function dateGroups()
    {
        return $this->hasMany(TimelineEventDateGroup::class, 'track_id');
    }

    public function events()
    {
        return $this->hasMany(TimelineEvent::class, 'track_id');
    }
}