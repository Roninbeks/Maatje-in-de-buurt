<?php

use App\Http\Controllers\ProfileController;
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

    Route::get('/colleagues', [ProfileController::class, 'showColleagues'])
        ->name('colleague');

    Route::get('/users', [ProfileController::class, 'showUsers'])
        ->name('user');

});

// Alleen Teamleader
Route::middleware(['auth', 'role:teamleader'])->group(function () {

    Route::post('/colleagues/roles', [ProfileController::class, 'storeRoles'])
        ->name('colleague.roles.store');

    Route::post('/colleagues/create', [ProfileController::class, 'createColleagues'])
        ->name('colleague.create');

    Route::put('/colleagues/{user}', [ProfileController::class, 'updateColleague'])
        ->name('colleague.update');

    Route::delete('/colleagues/{user}', [ProfileController::class, 'destroyColleague'])
        ->name('colleague.destroy');

});
