<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StandingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'identificador'      => $this->team_id,
            'nom'                => $this->team->name,
            'punts'              => $this->points,
            'diferencia_de_gols' => $this->goalsScored - $this->goalsAgainst,
            'gols_a_favor'       => $this->goalsScored,
            'gols_en_contra'     => $this->goalsAgainst,
        ];
    }
}
