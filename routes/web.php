<?php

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
