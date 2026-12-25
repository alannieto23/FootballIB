<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->id,
            'nom'      => $this->name,
            'partit'   => $this->localTeam->name . ' vs ' . $this->visitorTeam->name,
            'resultat' => $this->goals_home . ' - ' . $this->goals_away,
            'data'     => $this->day,
            'hora'     => $this->hour,
            'mitjana'  => $this->countScore > 0 ? round($this->totalScore / $this->countScore, 2) : null,
            'comments' => EventCommentResource::collection($this->whenLoaded('comments')),
        ];
    }
}
