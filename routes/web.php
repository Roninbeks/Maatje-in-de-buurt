<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/register', 'auth/Register')
    ->middleware('guest')
    ->name('register');

Route::inertia('/login', 'auth/Login')
    ->middleware('guest')
    ->name('login');

// Medewerkers
Route::inertia('/colleagues', 'profile/Colleague')
    ->middleware('auth')
    ->name('colleagues.index');