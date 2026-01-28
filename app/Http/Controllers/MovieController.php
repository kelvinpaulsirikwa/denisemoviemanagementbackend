<?php

namespace App\Http\Controllers;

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
}
