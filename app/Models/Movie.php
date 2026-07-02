<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    public function ratings()
{
    return $this->hasMany(Rating::class);
}

protected $fillable = [
    'movie_title',
    'director',
    'movie_type',
    'release_year',
    'description',
];
}
