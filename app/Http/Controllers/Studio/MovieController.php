<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Category;
use App\Models\Studio;
use App\Models\MoviePart;

class MovieController extends Controller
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
            return redirect()->route('studio.dashboard')
                ->with('error', 'No studio associated with your account.');
        }

        $movies = Movie::where('company_id', $studio->id)
            ->with(['category', 'movieParts'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('studio.movies.index', compact('movies', 'studio'));
    }

    public function create()
    {
        $user = auth()->user();
        $studio = Studio::where('owner_id', $user->id)->first();
        
        if (!$studio) {
            return redirect()->route('studio.dashboard')
                ->with('error', 'No studio associated with your account.');
        }

        $categories = Category::all();
        return view('studio.movies.create', compact('categories', 'studio'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $studio = Studio::where('owner_id', $user->id)->first();
        
        if (!$studio) {
            return redirect()->route('studio.dashboard')
                ->with('error', 'No studio associated with your account.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'trailer_url' => 'nullable|file|mimes:mp4,avi,mov,wmv|max:102400', // 100MB max
            'release_year' => 'required|integer|min:1900|max:' . date('Y'),
        ]);

        $trailerPath = null;
        if ($request->hasFile('trailer_url')) {
            $trailerPath = $request->file('trailer_url')->store('studios/' . $studio->id . '/trailers', 'public');
        }

        Movie::create([
            'title' => $request->title,
            'category_id' => $request->category_id,
            'company_id' => $studio->id,
            'description' => $request->description,
            'trailer_url' => $trailerPath,
            'release_year' => $request->release_year,
        ]);

        return redirect()->route('studio.movies.index')
            ->with('success', 'Movie created successfully.');
    }

    public function show(Movie $movie)
    {
        $user = auth()->user();
        $studio = Studio::where('owner_id', $user->id)->first();
        
        if (!$studio || $movie->company_id !== $studio->id) {
            abort(403, 'Unauthorized action.');
        }

        $movie->load(['category', 'movieParts', 'studio']);
        return view('studio.movies.show', compact('movie'));
    }

    public function edit(Movie $movie)
    {
        $user = auth()->user();
        $studio = Studio::where('owner_id', $user->id)->first();
        
        if (!$studio || $movie->company_id !== $studio->id) {
            abort(403, 'Unauthorized action.');
        }

        $categories = Category::all();
        return view('studio.movies.edit', compact('movie', 'categories', 'studio'));
    }

    public function update(Request $request, Movie $movie)
    {
        $user = auth()->user();
        $studio = Studio::where('owner_id', $user->id)->first();
        
        if (!$studio || $movie->company_id !== $studio->id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'trailer_url' => 'nullable|file|mimes:mp4,avi,mov,wmv|max:102400', // 100MB max
            'release_year' => 'required|integer|min:1900|max:' . date('Y'),
        ]);

        $updateData = [
            'title' => $request->title,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'release_year' => $request->release_year,
        ];

        if ($request->hasFile('trailer_url')) {
            // Delete old trailer if exists
            if ($movie->trailer_url) {
                $oldTrailerPath = storage_path('app/public/' . $movie->trailer_url);
                if (file_exists($oldTrailerPath)) {
                    unlink($oldTrailerPath);
                }
            }
            $updateData['trailer_url'] = $request->file('trailer_url')->store('studios/' . $studio->id . '/trailers', 'public');
        }

        $movie->update($updateData);

        return redirect()->route('studio.movies.index')
            ->with('success', 'Movie updated successfully.');
    }

    public function destroy(Movie $movie)
    {
        $user = auth()->user();
        $studio = Studio::where('owner_id', $user->id)->first();
        
        if (!$studio || $movie->company_id !== $studio->id) {
            abort(403, 'Unauthorized action.');
        }

        // Check if movie has parts
        if ($movie->movieParts()->count() > 0) {
            return redirect()->route('studio.movies.index')
                ->with('error', 'Cannot delete movie. It has associated parts.');
        }

        // Delete trailer if exists
        if ($movie->trailer_url) {
            $trailerPath = storage_path('app/public/' . $movie->trailer_url);
            if (file_exists($trailerPath)) {
                unlink($trailerPath);
            }
        }

        $movie->delete();

        return redirect()->route('studio.movies.index')
            ->with('success', 'Movie deleted successfully.');
    }

    // Movie Part CRUD Methods
    public function partsIndex(Movie $movie)
    {
        $user = auth()->user();
        $studio = Studio::where('owner_id', $user->id)->first();
        
        if (!$studio || $movie->company_id !== $studio->id) {
            abort(403, 'Unauthorized action.');
        }

        $parts = MoviePart::where('movie_id', $movie->id)
            ->orderBy('part_type')
            ->orderBy('part_number')
            ->get();

        return view('studio.movies.parts.index', compact('movie', 'parts', 'studio'));
    }

    public function partsCreate(Movie $movie)
    {
        $user = auth()->user();
        $studio = Studio::where('owner_id', $user->id)->first();
        
        if (!$studio || $movie->company_id !== $studio->id) {
            abort(403, 'Unauthorized action.');
        }

        return view('studio.movies.parts.create', compact('movie', 'studio'));
    }

    public function partsStore(Request $request, Movie $movie)
    {
        $user = auth()->user();
        $studio = Studio::where('owner_id', $user->id)->first();
        
        if (!$studio || $movie->company_id !== $studio->id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'part_type' => 'required|string|in:episode,scene,segment,chapter',
            'part_number' => 'required|integer|min:1',
            'video_url' => 'required|file|mimes:mp4,avi,mov,wmv|max:204800', // 200MB max
            'duration' => 'nullable|string|max:50',
        ]);

        $videoPath = $request->file('video_url')->store('studios/' . $studio->id . '/movies/' . $movie->id . '/parts', 'public');

        MoviePart::create([
            'movie_id' => $movie->id,
            'part_type' => $request->part_type,
            'part_number' => $request->part_number,
            'video_url' => $videoPath,
            'duration' => $request->duration,
        ]);

        return redirect()->route('studio.movies.parts.index', $movie)
            ->with('success', 'Movie part created successfully.');
    }

    public function partsShow(Movie $movie, MoviePart $part)
    {
        $user = auth()->user();
        $studio = Studio::where('owner_id', $user->id)->first();
        
        if (!$studio || $movie->company_id !== $studio->id || $part->movie_id !== $movie->id) {
            abort(403, 'Unauthorized action.');
        }

        return view('studio.movies.parts.show', compact('movie', 'part', 'studio'));
    }

    public function partsEdit(Movie $movie, MoviePart $part)
    {
        $user = auth()->user();
        $studio = Studio::where('owner_id', $user->id)->first();
        
        if (!$studio || $movie->company_id !== $studio->id || $part->movie_id !== $movie->id) {
            abort(403, 'Unauthorized action.');
        }

        return view('studio.movies.parts.edit', compact('movie', 'part', 'studio'));
    }

    public function partsUpdate(Request $request, Movie $movie, MoviePart $part)
    {
        $user = auth()->user();
        $studio = Studio::where('owner_id', $user->id)->first();
        
        if (!$studio || $movie->company_id !== $studio->id || $part->movie_id !== $movie->id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'part_type' => 'required|string|in:episode,scene,segment,chapter',
            'part_number' => 'required|integer|min:1',
            'video_url' => 'nullable|file|mimes:mp4,avi,mov,wmv|max:204800', // 200MB max
            'duration' => 'nullable|string|max:50',
        ]);

        $updateData = [
            'part_type' => $request->part_type,
            'part_number' => $request->part_number,
            'duration' => $request->duration,
        ];

        if ($request->hasFile('video_url')) {
            // Delete old video if exists
            if ($part->video_url) {
                $oldVideoPath = storage_path('app/public/' . $part->video_url);
                if (file_exists($oldVideoPath)) {
                    unlink($oldVideoPath);
                }
            }
            $updateData['video_url'] = $request->file('video_url')->store('studios/' . $studio->id . '/movies/' . $movie->id . '/parts', 'public');
        }

        $part->update($updateData);

        return redirect()->route('studio.movies.parts.index', $movie)
            ->with('success', 'Movie part updated successfully.');
    }

    public function partsDestroy(Movie $movie, MoviePart $part)
    {
        $user = auth()->user();
        $studio = Studio::where('owner_id', $user->id)->first();
        
        if (!$studio || $movie->company_id !== $studio->id || $part->movie_id !== $movie->id) {
            abort(403, 'Unauthorized action.');
        }

        // Delete video if exists
        if ($part->video_url) {
            $videoPath = storage_path('app/public/' . $part->video_url);
            if (file_exists($videoPath)) {
                unlink($videoPath);
            }
        }

        $part->delete();

        return redirect()->route('studio.movies.parts.index', $movie)
            ->with('success', 'Movie part deleted successfully.');
    }
}
