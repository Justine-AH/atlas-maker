<?php

use App\Http\Controllers\TimelineEventController;
use App\Http\Controllers\TimelineEventDateGroupController;
use App\Http\Controllers\TimelineTrackController;
use App\Http\Controllers\TimelineTagController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home');
});
Route::get('/timeline', [TimelineTrackController::class, 'index'])
    ->name('timeline.index');

Route::get('/timeline/{track}', [TimelineTrackController::class, 'show'])
    ->name('timeline.show');

Route::get('/timeline/{track}/edit', [TimelineTrackController::class, 'edit'])
    ->name('timeline.edit');

Route::post('/timeline', [TimelineTrackController::class, 'store'])
    ->name('timeline.store');

Route::delete('/timeline/{track}', [TimelineTrackController::class, 'destroy'])
    ->name('timeline.destroy');

Route::post('/timeline/{track}/events', [TimelineEventController::class, 'store'])
    ->name('timeline.events.store');

Route::post('/timeline/{track}/events', [TimelineEventController::class, 'validate'])
    ->name('timeline.events.validate');

Route::post('/tags/sync/{track}', [TimelineTagController::class, 'sync'])
    ->name('timeline.tags.sync');

Route::post('/date/sync/{track}', [TimelineEventDateGroupController::class, 'sync'])
    ->name('timeline.date.sync');

Route::get('/maps', fn () => Inertia::render('Maps'));
Route::get('/entities', fn () => Inertia::render('Entities'));
