<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TimelineEventDateResource extends JsonResource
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
            'index' => $this->index,
            'year' => $this->year,
            'month' => $this->month,
            'day' => $this->day,

            // camelCase transformation
            'dateGroup' => $this->whenLoaded('dateGroup', function () {
                return (new TimelineEventDateGroupResource($this->dateGroup))->resolve();
            }),
        ];
    }
}
