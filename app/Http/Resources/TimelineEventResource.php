<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TimelineEventResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'body' => $this->body,

            'trackId' => $this->track_id,

            'primaryTag' => $this->whenLoaded('primaryTag', function () {
                return (new TimelineEventDateGroupResource($this->primaryTag))->resolve();
            }),

            'tags' => TimelineTagResource::collection(
                $this->whenLoaded('tags')
            )->resolve(),

            'dates' => TimelineEventDateResource::collection(
                $this->whenLoaded('dates')
            )->resolve(),
        ];
    }
}
