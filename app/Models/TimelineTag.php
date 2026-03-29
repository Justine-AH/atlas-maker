<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class TimelineTag extends Model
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
        return $this->belongsTo(TimelineTag::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(TimelineTag::class, 'parent_id');
    }
    
    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }

    public function events()
    {
        return $this->belongsToMany(
            TimelineEvent::class,
            'timeline_event_tag'
        );
    }
    
    public function ancestors()
    {
        $ancestors = collect();
        $parent = $this->parent;

        while ($parent) {
            $ancestors->push($parent);
            $parent = $parent->parent;
        }

        return $ancestors;
    }
}