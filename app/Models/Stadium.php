<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stadium extends Model
{
    protected $fillable = [
        'name',
        'address',
        'location_id'
    ];

    protected $hidden = [
        'id',
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
    public function teams()
    {
        return $this->hasMany(Team::class);
    }
}
