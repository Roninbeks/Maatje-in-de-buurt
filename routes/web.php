<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/register', 'auth/Register')
    ->middleware('guest')
    ->name('register');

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

Route::inertia('/colleagues', 'profile/Colleague')
    ->middleware('auth')
    ->name('colleagues.index');