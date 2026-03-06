<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\TimelineTrackController;

Route::get('/', function () {
    return Inertia::render('Home');
});
Route::get('/timeline', [TimelineTrackController::class, 'index'])->name('timeline.index');
Route::post('/tracks', [TimelineTrackController::class, 'store'])->name('timeline.store');
Route::get('/maps', fn () => Inertia::render('Maps'));
Route::get('/entities', fn () => Inertia::render('Entities'));