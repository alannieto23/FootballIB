<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $fillable = [
        'name',
        'country_id'
    ];

    protected $hidden = [
        'id',
    ];
    public function country()
    {
        return $this->belongsTo(Country::class);
    }
    public function locations()
    {
        return $this->hasMany(Location::class);
    }
}
