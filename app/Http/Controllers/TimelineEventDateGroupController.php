<?php

namespace App\Http\Controllers;

use App\Models\TimelineEventDateGroup;
use App\Models\TimelineTrack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TimelineEventDateGroupController extends Controller
{
    public function sync(Request $request, TimelineTrack $track)
    {
        $data = $request->input('dateGroups', []);

        DB::transaction(function () use ($data, $track) {

            $existingIds = collect();

            $sync = function ($nodes) use ($track, &$existingIds) {
                foreach ($nodes as $node) {

                    if (str_starts_with($node['id'], 'temp-')) {
                        $date = TimelineEventDateGroup::create([
                            'track_id' => $track->id,
                            'name' => $node['name'],
                            'index' => $node['index'],
                            'color' => $node['color'],
                        ]);
                    } else {
                        $date = TimelineEventDateGroup::findOrFail($node['id']);

                        $date->update([
                            'index' => $node['index'],
                        ]);
                    }

                    $existingIds->push($date->id);
                }
            };

            $sync($data);

            TimelineEventDateGroup::where('track_id', $track->id)
                ->whereNotIn('id', $existingIds)
                ->delete();
        });

        return redirect()
            ->route('timeline.edit', $track->slug)
            ->with('success', 'Date Group Updated.');
    }
}
