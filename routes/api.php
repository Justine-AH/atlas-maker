<?php

use Illuminate\Support\Facades\Route;
use App\Models\TimelineTrack;
use App\Http\Resources\TimelineTrackResource;

Route::get('/tracks', function () {
    $tracks = TimelineTrack::with([
        'tags',
        'events.dates.dateGroup',
        'events.primaryTag',
        'events.tags',
    ])->get();

    return TimelineTrackResource::collection($tracks);
});