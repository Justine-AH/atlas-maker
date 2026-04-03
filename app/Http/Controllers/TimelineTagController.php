<?php

namespace App\Http\Controllers;

use App\Models\TimelineTag;
use App\Models\TimelineTrack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TimelineTagController extends Controller
{
    public function sync(Request $request, TimelineTrack $track)
    {
        $data = $request->input('tags', []);

        DB::transaction(function () use ($data, $track) {

            $existingIds = collect();

            $sync = function ($nodes, $parentId = null) use (&$sync, $track, &$existingIds) {
                foreach ($nodes as $node) {

                    if (str_starts_with($node['id'], 'temp-')) {
                        $tag = TimelineTag::create([
                            'track_id' => $track->id,
                            'name' => $node['name'],
                            'parent_id' => $parentId,
                            'color' => $node['color'],
                        ]);
                    } else {
                        $tag = TimelineTag::findOrFail($node['id']);

                        $tag->update([
                            'name' => $node['name'],
                            'color' => $node['color'],
                            'parent_id' => $parentId,
                        ]);
                    }

                    $existingIds->push($tag->id);

                    // RECURSE
                    if (!empty($node['children'])) {
                        $sync($node['children'], $tag->id);
                    }
                }
            };

            $sync($data);

            // DELETE removed tags
            TimelineTag::where('track_id', $track->id)
                ->whereNotIn('id', $existingIds)
                ->delete();
        });

        return redirect()
            ->route('timeline.edit', $track->slug)
            ->with('success', 'Tags Updated.');
    }
}
