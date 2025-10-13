<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\ImageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard route
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Image upload + analysis routes
Route::middleware(['auth'])->group(function () {
    // Upload form (named upload.form for your Blade link)
    Route::get('/upload', [ImageController::class, 'showUpload'])->name('upload.form');

    // Upload submission
    Route::post('/upload', [ImageController::class, 'upload'])->name('upload.process');

    // Facial feature recommendations
    Route::get('/recommendations/{region}', [RecommendationController::class, 'showRegion'])
        ->name('recommendations.region');

    // Makeup tutorials for each region
    Route::get('/tutorials/{region}', [RecommendationController::class, 'showTutorial'])
        ->name('tutorials.region');
});

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
