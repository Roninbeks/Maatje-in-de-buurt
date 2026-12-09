<?php

use App\Http\Controllers\ColleagueController;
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

    Route::get('/colleagues', [ColleagueController::class, 'showColleagues'])
        ->name('colleague');

});

// Alleen Teamleader
Route::middleware(['auth', 'role:teamleader'])->group(function () {

    Route::post('/colleagues/roles', [ColleagueController::class, 'storeRoles'])
        ->name('colleague.roles.store');

    Route::post('/colleagues/create', [ColleagueController::class, 'createColleagues'])
        ->name('colleague.create');

    Route::put('/colleagues/{user}', [ColleagueController::class, 'updateColleague'])
        ->name('colleague.update');

    Route::delete('/colleagues/{user}', [ColleagueController::class, 'destroyColleague'])
        ->name('colleague.destroy');

});
