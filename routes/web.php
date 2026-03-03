<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Models\TimelineTrack;
use App\Http\Resources\TimelineTrackResource;

Route::get('/', function () {
    return Inertia::render('Home');
});
Route::get('/timeline', function () {
    $tracks = TimelineTrack::with([
        'tags',
        'events.tags',
        'events.primaryTag',
        'events.dates.dateGroup',
    ])->get();

    return Inertia::render('Timeline', [
        'tracks' => TimelineTrackResource::collection($tracks)->resolve(),
    ]);
})->name('timeline.index');
Route::get('/maps', fn () => Inertia::render('Maps'));
Route::get('/entities', fn () => Inertia::render('Entities'));