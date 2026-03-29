<?php

namespace App\Http\Controllers;

use App\Models\TimelineTrack;
use App\Http\Resources\TimelineTrackResource;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;

class TimelineTrackController extends Controller
{
    public function index()
    {
        $tracklist = TimelineTrack::select('id', 'name', 'description', 'slug')
            ->orderBy('created_at')
            ->get();

        return Inertia::render('Timeline/Index', [
            'tracklist' => $tracklist,
        ]);
    }

    public function show(TimelineTrack $track)
    {
        $track->load([
            'tags',
            'events.tags',
            'events.primaryTag',
            'events.dates.dateGroup',
        ]);

        $tracklist = TimelineTrack::select('id', 'name', 'slug')
            ->orderBy('created_at')
            ->get();

        return Inertia::render('Timeline/Show', [
            'track' => new TimelineTrackResource($track), 
            'tracklist' => $tracklist,
        ]);
    }
    
    public function edit(TimelineTrack $track)
    {
        $track->load([
            // 'tags',
            // 'tags.children',
            'tags' => function ($query) {
                $query->whereNull('parent_id')
                    ->with('childrenRecursive');
            },
            'dateGroups',
            'events.tags',
            'events.primaryTag',
            'events.dates.dateGroup',
        ]);

        $tracklist = TimelineTrack::select('id', 'name', 'slug')
            ->orderBy('created_at')
            ->get();

        return Inertia::render('Timeline/Edit', [
            'track' => new TimelineTrackResource($track),
            'tracklist' => $tracklist,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;

        while (TimelineTrack::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter++;
        }

        TimelineTrack::create([
            'name' => $validated['name'],
            'slug' => $slug,
        ]);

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
