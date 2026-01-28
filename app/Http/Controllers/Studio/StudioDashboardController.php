<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Studio;
use App\Models\Movie;
use App\Models\MoviePart;
use App\Models\Category;

class StudioDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:studio');
    }

    public function index()
    {
        $user = auth()->user();
        $studio = Studio::where('owner_id', $user->id)->first();
        
        if (!$studio) {
            return redirect()->route('dashboard')->with('error', 'Studio not found.');
        }

        // Get all movies for this studio
        $movies = Movie::where('company_id', $studio->id)->get();
        
        // Calculate stats
        $totalMovies = $movies->count();
        $totalParts = MoviePart::whereIn('movie_id', $movies->pluck('id'))->count();
        
        // Parts by type
        $partsByType = MoviePart::selectRaw('part_type, COUNT(*) as count')
            ->whereIn('movie_id', $movies->pluck('id'))
            ->groupBy('part_type')
            ->get()
            ->pluck('count', 'part_type')
            ->toArray();

        // Recent movies
        $recentMovies = Movie::where('company_id', $studio->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Recent parts
        $recentParts = MoviePart::with('movie')
            ->whereIn('movie_id', $movies->pluck('id'))
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Movies by category
        $moviesByCategory = Movie::selectRaw('categories.name, COUNT(*) as count')
            ->join('categories', 'movies.category_id', '=', 'categories.id')
            ->where('movies.company_id', $studio->id)
            ->groupBy('categories.name')
            ->get()
            ->pluck('count', 'name')
            ->toArray();

        // Storage usage calculation
        $totalStorageSize = 0;
        $trailerSize = 0;
        $partsSize = 0;

        foreach ($movies as $movie) {
            if ($movie->trailer_url) {
                $trailerPath = storage_path('app/public/' . $movie->trailer_url);
                if (file_exists($trailerPath)) {
                    $trailerSize += filesize($trailerPath);
                }
            }
        }

        $parts = MoviePart::whereIn('movie_id', $movies->pluck('id'))->get();
        foreach ($parts as $part) {
            if ($part->video_url) {
                $partPath = storage_path('app/public/' . $part->video_url);
                if (file_exists($partPath)) {
                    $partsSize += filesize($partPath);
                }
            }
        }

        $totalStorageSize = $trailerSize + $partsSize;

        // Movies with most parts
        $moviesWithMostParts = Movie::withCount('movieParts')
            ->where('company_id', $studio->id)
            ->orderBy('movie_parts_count', 'desc')
            ->take(5)
            ->get();

        // Parts without duration
        $partsWithoutDuration = MoviePart::whereIn('movie_id', $movies->pluck('id'))
            ->whereNull('duration')
            ->count();

        // Movies without trailers
        $moviesWithoutTrailers = Movie::where('company_id', $studio->id)
            ->whereNull('trailer_url')
            ->count();

        // Latest activity
        $latestActivity = [];
        
        // Add recent movies to activity
        foreach ($recentMovies as $movie) {
            $latestActivity[] = [
                'type' => 'movie',
                'title' => $movie->title,
                'action' => 'Created',
                'time' => $movie->created_at->diffForHumans(),
                'icon' => '🎬'
            ];
        }

        // Add recent parts to activity
        foreach ($recentParts as $part) {
            $latestActivity[] = [
                'type' => 'part',
                'title' => ucfirst($part->part_type) . ' ' . $part->part_number . ' - ' . $part->movie->title,
                'action' => 'Added',
                'time' => $part->created_at->diffForHumans(),
                'icon' => '🎥'
            ];
        }

        // Sort by time
        usort($latestActivity, function($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });

        // Take only latest 10 activities
        $latestActivity = array_slice($latestActivity, 0, 10);

        return view('studio.dashboard', compact(
            'studio',
            'totalMovies',
            'totalParts',
            'partsByType',
            'recentMovies',
            'recentParts',
            'moviesByCategory',
            'totalStorageSize',
            'trailerSize',
            'partsSize',
            'moviesWithMostParts',
            'partsWithoutDuration',
            'moviesWithoutTrailers',
            'latestActivity'
        ));
    }
}
