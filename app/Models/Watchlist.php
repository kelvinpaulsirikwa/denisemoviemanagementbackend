<?php

namespace App\Models;

use App\Models\Movie;
use App\Models\ApiUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Watchlist extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'movie_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that owns the watchlist item.
     */
    public function user()
    {
        return $this->belongsTo(ApiUser::class);
    }

    /**
     * Get the movie that belongs to the watchlist.
     */
    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }
}
