<?php

use App\Http\Controllers\ColleagueController;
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

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile');

    Route::post('/profile/hobbies', [ProfileController::class, 'updateHobbies'])
        ->name('profile.hobbies.update');

    Route::post('/profile/regions', [ProfileController::class, 'updateRegion'])
        ->name('profile.regions.update');
});
