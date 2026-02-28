<?php

use Illuminate\Support\Facades\Route;
use App\Models\TimelineTrack;
use App\Http\Resources\TimelineTrackResource;

Route::get('/tracks', function () {
    $tracks = TimelineTrack::with([
        'groups',
        'dateGroups',
        'events.dates.dateGroup',
        'events.group',
    ])->get();

    return TimelineTrackResource::collection($tracks);
});