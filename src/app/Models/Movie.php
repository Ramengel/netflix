<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{

    protected $primaryKey = 'movie_id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'movie_id',
        'title',
        'content_type',
        'genre_primary',
        'genre_secondary',
        'release_year',
        'duration_minutes',
        'rating',
        'language',
        'country_of_origin'
    ];

    public function reviews()
    {
        return $this->hasMany(Review::class, 'movie_id', 'movie_id');
    }


    public function users()
    {
        return $this->hasManyThrough(
            User::class,
            Review::class,
            'movie_id',
            'user_id',
            'movie_id',
            'user_id'
        )->distinct();
    }
}
