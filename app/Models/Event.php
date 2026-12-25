<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'matchday_id',
        'day',
        'hour',
        'goals_home',
        'goals_away',
        'team_id_home',
        'team_id_away',
        'totalScore',
        'countScore',
    ];


    protected $hidden = [
        'id',

    ];

    public function matchday()
    {
        return $this->belongsTo(Matchday::class);
    }
    public function players()
    {
        return $this->belongsToMany(Player::class)->withTimestamps();
    }
    public function referees()
    {
        return $this->belongsToMany(Referee::class)->withTimestamps();
    }
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
    public function localTeam()
    {
        return $this->belongsTo(Team::class, 'team_id_home');
    }
    public function visitorTeam()
    {
        return $this->belongsTo(Team::class, 'team_id_away');
    }
}
