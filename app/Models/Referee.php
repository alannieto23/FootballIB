<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Referee extends Model
{
    protected $fillable = [
        'shirt_number',
        'person_id'
    ];

    protected $hidden = [
        'id',
    ];
    public function person()
    {
        return $this->belongsTo(Person::class);
    }
    public function events()
    {
        return $this->belongsToMany(Event::class)->withTimestamps();
    }
}
