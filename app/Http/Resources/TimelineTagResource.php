<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TimelineTagResource extends JsonResource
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
            'trackId' => $this->track_id,
            'parentId' => $this->parent_id,
            'color' => $this->color,
            'events' => $this->events,
            'children' => TimelineTagResource::collection(
                $this->whenLoaded('childrenRecursive')
            ),
            'parent' => $this->parent,
        ];
    }
}
