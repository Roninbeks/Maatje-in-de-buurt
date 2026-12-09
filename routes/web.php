<?php

use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => inertia('Welcome'))->name('home');

Route::get('/register', [RegistrationController::class, 'register'])
    ->middleware('guest')
    ->name('register');

Route::post('/register/next', [RegistrationController::class, 'next'])
    ->middleware('guest')
    ->name('register.next');

Route::get('/register/details', [RegistrationController::class, 'details'])
    ->middleware('guest')
    ->name('register.details');

Route::post('/register/complete', [RegistrationController::class, 'complete'])
    ->middleware('guest')
    ->name('register.complete');

Route::inertia('/login', 'auth/Login')
    ->middleware('guest')
    ->name('login');

Route::inertia('/dashboard', 'Dashboard')
    ->middleware('auth')
    ->name('dashboard');

Route::inertia('/', 'Welcome')
    ->name('Welcome');
