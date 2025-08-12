<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Model
{
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'email',
        'first_name',
        'last_name',
        'age',
        'gender',
        'country',
        'state_province',
        'city',
        'subscription_plan',
    ];

    public function reviews()
    {
        return $this->hasMany(Review::class, 'user_id', 'user_id');
    }

    public function movies()
    {
        return $this->hasManyThrough(
            Movie::class,
            Review::class,
            'user_id',
            'movie_id',
            'user_id',
            'movie_id'
        );
    }
}
