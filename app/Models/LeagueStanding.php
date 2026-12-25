<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeagueStanding extends Model
{
    protected $fillable = ['team_id', 'points', 'goalsScored', 'goalsAgainst'];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
