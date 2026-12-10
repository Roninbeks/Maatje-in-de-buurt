<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => inertia('Welcome'))->name('home');

Route::get('/register/details', [RegistrationController::class, 'details'])
    ->middleware('auth')
    ->name('register.details');

Route::post('/register/details', [RegistrationController::class, 'complete'])
    ->middleware('auth')
    ->name('register.details.complete');

Route::inertia('/login', 'auth/Login')
    ->middleware('guest')
    ->name('login');

Route::inertia('/dashboard', 'Dashboard')
    ->middleware('auth')
    ->name('dashboard');

Route::inertia('/', 'Welcome')
    ->name('Welcome');

Route::inertia('/profile', 'Profile')
    ->middleware('auth')
    ->name('Profile');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile');

    Route::post('/profile/hobbies', [ProfileController::class, 'updateHobbies'])
        ->name('profile.hobbies.update');

    Route::post('/profile/regions', [ProfileController::class, 'updateRegion'])
        ->name('profile.regions.update');
});
