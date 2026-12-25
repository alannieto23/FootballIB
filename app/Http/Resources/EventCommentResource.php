<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventCommentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'comentari'    => $this->comment,
            'status/score' => $this->status . ' / ' . $this->score,
            'images'       => ImageResource::collection($this->whenLoaded('images')),
        ];
    }
}
