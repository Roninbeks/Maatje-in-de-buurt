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

// Teamleader en colleague
Route::middleware(['auth', 'role:teamleader|colleague'])->group(function () {

    Route::inertia('/colleagues', 'profile/colleague', [
        'users' => fn () => User::with('role')
            ->whereHas('role', function ($query) {
                $query->whereIn('name', ['teamleader', 'colleague']);
            })
            ->get(),
    ])->name('colleague');

});

// Alleen Teamleader
Route::middleware(['auth', 'role:teamleader'])->group(function () {

    Route::post('/colleagues/roles', [ProfileController::class, 'storeRoles'])
        ->name('colleague.roles.store');

    Route::post('/colleagues/create', [ProfileController::class, 'storeColleagues'])
        ->name('colleague.create');

});