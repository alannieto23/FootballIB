<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $fillable = [
        'shirt_number',
        'person_id',
        'team_id'
    ];

    protected $hidden = [
        'id',
    ];
    public function person()
    {
        return $this->belongsTo(Person::class);
    }
    public function team()
    {
        return $this->belongsTo(Team::class);
    }
    public function events()
    {
        return $this->belongsToMany(Event::class)->withTimestamps();
    }
}
