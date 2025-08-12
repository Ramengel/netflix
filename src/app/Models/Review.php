<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{

    protected $primaryKey = 'review_id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'review_id',
        'user_id',
        'movie_id',
        'rating',
        'review_date',
        'device_type',
        'is_verified_watch',
        'helpful_votes',
        'total_votes',
        'review_text',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class, 'movie_id', 'movie_id');
    }
}
