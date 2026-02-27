<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\UserPropertyController;
use App\Http\Controllers\User\UserProfileController;

Route::middleware(['auth','role:user'])
    ->prefix('user')
    ->as('user.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

        // Properties (View Only)
        Route::get('/properties', [UserPropertyController::class, 'index'])->name('properties.index');
        Route::get('/properties/{property}', [UserPropertyController::class, 'show'])->name('properties.show');

        // Profile
        Route::get('/profile', [UserProfileController::class, 'index'])->name('profile');
        Route::post('/profile/update', [UserProfileController::class, 'updateProfile'])->name('profile.update');

        // Change Password (inside profile)
        Route::post('/profile/password', [UserProfileController::class, 'updatePassword'])->name('password.update');
    });