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
        'company_id',
        'description',
        'trailer_url',
        'release_year',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function studio()
    {
        return $this->belongsTo(Studio::class, 'company_id');
    }

    public function movieParts()
    {
        return $this->hasMany(MoviePart::class, 'movie_id');
    }
}
