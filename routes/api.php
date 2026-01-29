<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiUserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ApiStudioController;
use App\Http\Controllers\ApiMovieController;
use App\Http\Controllers\WatchlistController;
use App\Http\Controllers\StreamingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public routes
Route::post('/login', [ApiUserController::class, 'login']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Authentication routes
    Route::get('/user', [ApiUserController::class, 'user']);
    Route::post('/logout', [ApiUserController::class, 'logout']);
    Route::post('/logout-all', [ApiUserController::class, 'logoutAll']);
    
    // API User management routes
    Route::get('/users', [ApiUserController::class, 'index']);
    Route::get('/users/{id}', [ApiUserController::class, 'show']);
    Route::put('/users/{id}', [ApiUserController::class, 'update']);
    Route::delete('/users/{id}', [ApiUserController::class, 'destroy']);
    
    // Watchlist routes
    Route::get('/watchlist', [WatchlistController::class, 'index']);
    Route::post('/watchlist/add', [WatchlistController::class, 'add']);
    Route::delete('/watchlist/{movie_id}', [WatchlistController::class, 'remove']);
    Route::get('/watchlist/check/{movie_id}', [WatchlistController::class, 'check']);

    // Category routes (require authentication)
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{id}', [CategoryController::class, 'show']);
    Route::get('/categories/{id}/movies', [CategoryController::class, 'movies']);

    // Studio routes (require authentication)
    Route::get('/studios', [ApiStudioController::class, 'index']);
    Route::get('/studios/{id}', [ApiStudioController::class, 'show']);
    Route::get('/studios/{id}/movies', [ApiStudioController::class, 'movies']);

    // Movie routes (require authentication)
    Route::get('/movies', [ApiMovieController::class, 'index']);
    Route::get('/movies/search', [ApiMovieController::class, 'search']);
    Route::get('/movies/{id}', [ApiMovieController::class, 'show']);
    Route::get('/movies/{id}/stream', [ApiMovieController::class, 'stream']);
    Route::get('/movies/{id}/parts', [ApiMovieController::class, 'getMovieParts']);
    Route::get('/movies/{id}/trailer', [ApiMovieController::class, 'getMovieTrailer']);

    // Streaming routes (require authentication)
    Route::get('/stream/{movieId}/video', [StreamingController::class, 'streamVideo']);
    Route::get('/stream/{movieId}/hls', [StreamingController::class, 'generateHLS']);
    Route::get('/stream/part/{partId}/video', [StreamingController::class, 'streamPartVideo']);
    Route::get('/trailer/{movieId}/stream', [StreamingController::class, 'streamTrailer']);
});

// Default Laravel user route (can be removed if not needed)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
