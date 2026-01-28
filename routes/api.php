<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiUserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ApiStudioController;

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

// Public category routes (no authentication required)
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);
Route::get('/categories/{id}/movies', [CategoryController::class, 'movies']);

// Public studio routes (no authentication required)
Route::get('/studios', [ApiStudioController::class, 'index']);
Route::get('/studios/{id}', [ApiStudioController::class, 'show']);
Route::get('/studios/{id}/movies', [ApiStudioController::class, 'movies']);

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
});

// Default Laravel user route (can be removed if not needed)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
