<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\DonationController;

Route::get('/', function () {
       return redirect()->route('login');
    // return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        Route::resource('partners', PartnerController::class);
        Route::resource('volunteers', VolunteerController::class);
        Route::resource('blogs', BlogController::class);
        Route::resource('programs', ProgramController::class);
        Route::resource('events', EventController::class);
        Route::resource('donations', DonationController::class);

    
});

require __DIR__.'/auth.php';
