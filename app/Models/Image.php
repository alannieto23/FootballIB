<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Image extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    protected $fillable = [
        'url',
        'created_at'
    ];

    public function comment()
    {
        return $this->belongsTo(Comment::class, 'created_at', 'created_at');
    }
}
