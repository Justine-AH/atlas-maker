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

            'groupId' => $this->group_id, // renamed
            'trackId' => $this->track_id,

            'dates' => TimelineEventDateResource::collection(
                $this->whenLoaded('dates')
            ),

            'group' => new TimelineEventGroupResource($this->whenLoaded('group')),
        ];
    }
}
