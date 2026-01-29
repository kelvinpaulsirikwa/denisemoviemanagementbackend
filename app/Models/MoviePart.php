<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MoviePart extends Model
{
    use HasFactory;

    protected $fillable = [
        'movie_id',
        'title',
        'part_type',
        'part_number',
        'video_url',
        'duration',
    ];

    public function movie()
    {
        return $this->belongsTo(Movie::class, 'movie_id');
    }
}
