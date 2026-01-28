<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Studio;
use App\Models\Category;
use App\Models\Movie;
use App\Models\MoviePart;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'studio') {
                return redirect()->route('studio.dashboard');
            }
            
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }

    public function dashboard()
    {
        $user = Auth::user();
        return view('dashboard', compact('user'));
    }

    public function adminDashboard()
    {
        $user = Auth::user();
        
        // System Statistics
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalStudios = User::where('role', 'studio')->count();
        $totalRegularUsers = User::where('role', 'user')->count();
        
        $totalStudiosCount = Studio::count();
        $totalCategories = Category::count();
        $totalMovies = Movie::count();
        $totalMovieParts = MoviePart::count();
        
        // Recent Statistics
        $recentUsers = User::where('created_at', '>=', now()->subDays(30))->count();
        $recentMovies = Movie::where('created_at', '>=', now()->subDays(30))->count();
        $recentStudios = Studio::where('created_at', '>=', now()->subDays(30))->count();
        
        // Movies by Category
        $moviesByCategory = Category::withCount('movies')->get();
        
        // Movies by Studio (Top 10)
        $moviesByStudio = Studio::withCount('movies')
            ->orderBy('movies_count', 'desc')
            ->limit(10)
            ->get();
        
        // User Distribution by Gender
        $usersByGender = User::selectRaw('gender, COUNT(*) as count')
            ->groupBy('gender')
            ->get();
        
        // Movies by Release Year
        $moviesByYear = Movie::selectRaw('release_year, COUNT(*) as count')
            ->groupBy('release_year')
            ->orderBy('release_year', 'desc')
            ->limit(10)
            ->get();
        
        // Movie Parts by Type
        $moviePartsByType = MoviePart::selectRaw('part_type, COUNT(*) as count')
            ->groupBy('part_type')
            ->get();
        
        // Latest Records
        $latestUsers = User::latest()->limit(5)->get();
        $latestMovies = Movie::with(['category', 'studio'])->latest()->limit(5)->get();
        $latestStudios = Studio::with('owner')->latest()->limit(5)->get();
        
        return view('admin.dashboard', compact(
            'user',
            'totalUsers', 'totalAdmins', 'totalStudios', 'totalRegularUsers',
            'totalStudiosCount', 'totalCategories', 'totalMovies', 'totalMovieParts',
            'recentUsers', 'recentMovies', 'recentStudios',
            'moviesByCategory', 'moviesByStudio', 'usersByGender', 'moviesByYear',
            'moviePartsByType', 'latestUsers', 'latestMovies', 'latestStudios'
        ));
    }

    public function studioDashboard()
    {
        $user = Auth::user();
        return view('studio.dashboard', compact('user'));
    }
}
