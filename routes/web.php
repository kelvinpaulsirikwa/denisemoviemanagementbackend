<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudioController;
use App\Http\Controllers\Studio\MovieController;
use App\Http\Controllers\Studio\StudioDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SwaggerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Authentication Routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Routes (Protected)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    
    // Profile Management Routes (All authenticated users)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Admin Dashboard
    Route::get('/admin/dashboard', [AuthController::class, 'adminDashboard'])
        ->name('admin.dashboard')
        ->middleware('role:admin');
    
    // Studio Dashboard
    Route::get('/studio/dashboard', [AuthController::class, 'studioDashboard'])
        ->name('studio.dashboard')
        ->middleware('role:studio');
    
    // Studio Dashboard Route (Studio only)
    Route::middleware('role:studio')->prefix('studio')->name('studio.')->group(function () {
        Route::get('/dashboard', [StudioDashboardController::class, 'index'])->name('dashboard');
        
        // Studio Movie Management Routes (Studio only)
        Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
        Route::get('/movies/create', [MovieController::class, 'create'])->name('movies.create');
        Route::post('/movies', [MovieController::class, 'store'])->name('movies.store');
        Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');
        Route::get('/movies/{movie}/edit', [MovieController::class, 'edit'])->name('movies.edit');
        Route::put('/movies/{movie}', [MovieController::class, 'update'])->name('movies.update');
        Route::delete('/movies/{movie}', [MovieController::class, 'destroy'])->name('movies.destroy');
        
        // Movie Part Management Routes
        Route::get('/movies/{movie}/parts', [MovieController::class, 'partsIndex'])->name('movies.parts.index');
        Route::get('/movies/{movie}/parts/create', [MovieController::class, 'partsCreate'])->name('movies.parts.create');
        Route::post('/movies/{movie}/parts', [MovieController::class, 'partsStore'])->name('movies.parts.store');
        Route::get('/movies/{movie}/parts/{part}', [MovieController::class, 'partsShow'])->name('movies.parts.show');
        Route::get('/movies/{movie}/parts/{part}/edit', [MovieController::class, 'partsEdit'])->name('movies.parts.edit');
        Route::put('/movies/{movie}/parts/{part}', [MovieController::class, 'partsUpdate'])->name('movies.parts.update');
        Route::delete('/movies/{movie}/parts/{part}', [MovieController::class, 'partsDestroy'])->name('movies.parts.destroy');
    });
    
    // User Management Routes (Admin only)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        
        // Studio Management Routes (Admin only)
        Route::get('/studios', [StudioController::class, 'index'])->name('studios.index');
        Route::get('/studios/create', [StudioController::class, 'create'])->name('studios.create');
        Route::post('/studios', [StudioController::class, 'store'])->name('studios.store');
        Route::get('/studios/{studio}', [StudioController::class, 'show'])->name('studios.show');
        Route::get('/studios/{studio}/edit', [StudioController::class, 'edit'])->name('studios.edit');
        Route::put('/studios/{studio}', [StudioController::class, 'update'])->name('studios.update');
        Route::delete('/studios/{studio}', [StudioController::class, 'destroy'])->name('studios.destroy');
    });
});

// Swagger Documentation Routes
Route::get('/api/docs', [SwaggerController::class, 'index'])->name('swagger.index');
Route::get('/api/docs.json', [SwaggerController::class, 'json'])->name('swagger.json');
