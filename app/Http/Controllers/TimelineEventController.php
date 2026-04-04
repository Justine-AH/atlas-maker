<?php

namespace App\Http\Controllers;

use App\Models\TimelineTrack;
use App\Models\TimelineEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class TimelineEventController extends Controller
{
    public function store(Request $request, TimelineTrack $track)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'nullable|string',

            'primaryTag' => 'required|uuid|exists:timeline_tags,id',
            'tags' => 'array',
            'tags.*' => 'uuid|exists:timeline_tags,id',

            'dates' => 'required|array|min:1',
            'dates.*.dateGroup' => 'required|uuid|exists:timeline_event_date_groups,id',
            'dates.*.year' => 'required|integer',
            'dates.*.month' => 'nullable|integer|min:1',
            'dates.*.day' => 'nullable|integer|min:1',
        ], [],
        [
            'title' => '[Title]',
            'body' => '[Body]',
            'tags' => '[Tags]',
            'dates' => '[Dates]',
            'dates.*.month' => '[Date Month]',
            'dates.*.day' => '[Date Day]',
            'primaryTag' => '[Primary Tag]',
            'dates.*.dateGroup' => '[Date Calendar]',
            'dates.*.year' => '[Date Year]',
        ]);

        DB::transaction(function () use ($validated, $track) {

            $event = TimelineEvent::create([
                'track_id' => $track->id,
                'primary_tag_id' => $validated['primary_tag'],
                'title' => $validated['title'],
                'body' => $validated['body'] ?? null,
            ]);

            $tagIds = collect([
                $validated['primary_tag'],
                ...($validated['tags'] ?? [])
            ])->unique()->values()->toArray();

            $event->tags()->attach($tagIds);

            foreach ($validated['dates'] as $date) {
                $event->dates()->create([
                    'date_group_id' => $date['dateGroup'],
                    'year' => $date['year'],
                    'month' => $date['month'] ?? null,
                    'day' => $date['day'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('timeline.edit', $track->slug)
            ->with('success', 'Event created.');
    }

    public function validate(Request $request, TimelineTrack $track)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'nullable|string',

            'primaryTag' => 'required|uuid|exists:timeline_tags,id',
            'tags' => 'array',
            'tags.*' => 'uuid|exists:timeline_tags,id',

            'dates' => 'required|array|min:1',
            'dates.*.dateGroup' => 'required|uuid|exists:timeline_event_date_groups,id',
            'dates.*.year' => 'required|integer',
            'dates.*.month' => 'nullable|integer|min:1',
            'dates.*.day' => 'nullable|integer|min:1',
        ], [],
        [
            'title' => '[Title]',
            'body' => '[Body]',
            'tags' => '[Tags]',
            'dates' => '[Dates]',
            'dates.*.month' => '[Date Month]',
            'dates.*.day' => '[Date Day]',
            'primaryTag' => '[Primary Tag]',
            'dates.*.dateGroup' => '[Date Calendar]',
            'dates.*.year' => '[Date Year]',
        ]);

        return response()->json([
            'valid' => true,
            'data' => $validated
        ]);
    }
}
