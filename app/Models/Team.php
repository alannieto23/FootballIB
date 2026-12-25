<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = [
        'name',
        'stadium_id'
    ];

    protected $hidden = [
        'id',
    ];

    public function stadium()
    {
        return $this->belongsTo(Stadium::class);
    }
    public function players()
    {
        return $this->hasMany(Player::class);
    }
    public function localEvents()
    {
        return $this->hasMany(Event::class, 'team_id_home');
    }
    public function visitorEvents()
    {
        return $this->hasMany(Event::class, 'team_id_away');
    }
}
