<?php

use App\Http\Controllers\ProfileController;
use App\Models\User;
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

Route::middleware(['auth', 'role:teamleader|colleague'])->group(function () {

    Route::inertia('/colleagues', 'profile/colleague', [
        'users' => fn () => User::with('role')
            ->whereHas('role', function ($query) {
                $query->whereIn('name', ['teamleader', 'colleague']);
            })
            ->get(),
    ])
        ->middleware('auth')
        ->name('colleague');

    Route::post('/colleagues/roles', [ProfileController::class, 'storeRoles'])
        ->middleware('auth')
        ->name('colleague.roles.store');

});
