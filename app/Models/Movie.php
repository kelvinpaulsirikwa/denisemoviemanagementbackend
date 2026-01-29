<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category_id',
        'studio_id',
        'description',
        'trailer_url',
        'release_year',
        'duration',
        'rating',
        'poster_url',
        'video_url',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function studio()
    {
        return $this->belongsTo(Studio::class, 'studio_id');
    }

    public function movieParts()
    {
        return $this->hasMany(MoviePart::class, 'movie_id');
    }

    public function parts()
    {
        return $this->hasMany(MoviePart::class, 'movie_id');
    }
}
