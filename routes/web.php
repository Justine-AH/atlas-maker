<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home');
});
Route::get('/timeline', fn () => Inertia::render('Timeline'));
Route::get('/maps', fn () => Inertia::render('Maps'));
Route::get('/entities', fn () => Inertia::render('Entities'));