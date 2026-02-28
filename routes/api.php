<?php

use Illuminate\Support\Facades\Route;
use App\Models\TimelineTrack;

Route::get('/tracks', function () {
    return TimelineTrack::with([
        'groups.children',
        'events.dates.dateGroup',
    ])->get();
});