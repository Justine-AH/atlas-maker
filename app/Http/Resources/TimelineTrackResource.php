<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TimelineTrackResource extends JsonResource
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
            'name' => $this->name,
            'description' => $this->description,
            'slug' => $this->slug,

            'tags' => TimelineTagResource::collection(
                $this->whenLoaded('tags')
            ),

            'dateGroups' => TimelineEventDateGroupResource::collection(
                $this->whenLoaded('dateGroups')
            ),

            'events' => TimelineEventResource::collection(
                $this->whenLoaded('events')
            ),
        ];
    }
}
