<?php

namespace App\Http\Controllers;

use App\Models\TimelineTrack;
use App\Http\Resources\TimelineTrackResource;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TimelineTrackController extends Controller
{
    public function index()
    {
        $tracks = TimelineTrack::with([
            'tags',
            'events.tags',
            'events.primaryTag',
            'events.dates.dateGroup',
        ])->get();

        return Inertia::render('Timeline', [
            'tracks' => TimelineTrackResource::collection($tracks),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        TimelineTrack::create($validated);

        return redirect()->route('timeline.index');
    }

    public function update(Request $request, TimelineTrack $track)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $track->update($validated);

        return redirect()->route('timeline.index');
    }

    public function destroy(TimelineTrack $track)
    {
        $track->delete();

        return redirect()->route('timeline.index');
    }
}
