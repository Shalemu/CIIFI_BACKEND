<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\VolunteerController;
use App\Http\Controllers\Api\PartnerController;
use App\Http\Controllers\Api\DonationController;

// ------------------------
// Public routes (no auth)
// ------------------------

// Auth public routes
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
});

// Donations: anyone can add

Route::post('donations', [DonationController::class, 'store']);

// Blogs: anyone can view
Route::get('blogs', [BlogController::class, 'index']);
Route::get('blogs/{blog}', [BlogController::class, 'show']);

// Partners: anyone can view and post
Route::get('partners', [PartnerController::class, 'index']);
Route::get('partners/{partner}', [PartnerController::class, 'show']);
Route::post('partners', [PartnerController::class, 'store']);

// Volunteers: anyone can post
Route::post('volunteers', [VolunteerController::class, 'store']);

// ------------------------
// Protected routes (JWT)
// ------------------------
Route::middleware('auth:api')->prefix('v1')->group(function () {

    // Auth
    Route::get('profile', [AuthController::class, 'profile']);
    Route::post('logout', [AuthController::class, 'logout']);

    // Blogs: create, update, delete
    Route::post('blogs', [BlogController::class, 'store']);
    Route::put('blogs/{blog}', [BlogController::class, 'update']);
    Route::delete('blogs/{blog}', [BlogController::class, 'destroy']);

    // Partners: update, delete
    Route::put('partners/{partner}', [PartnerController::class, 'update']);
    Route::delete('partners/{partner}', [PartnerController::class, 'destroy']);

    // Volunteers: update, delete
    Route::put('volunteers/{volunteer}', [VolunteerController::class, 'update']);
    Route::delete('volunteers/{volunteer}', [VolunteerController::class, 'destroy']);

        // Donations (protected)
    Route::get('donations', [DonationController::class, 'index']);       // View all donations
    Route::get('donations/{id}', [DonationController::class, 'show']);   // View one donation
    Route::put('donations/{id}', [DonationController::class, 'update']); // Update
    Route::delete('donations/{id}', [DonationController::class, 'destroy']); // Delete
});
