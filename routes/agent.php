<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Agent\DashboardController;
use App\Http\Controllers\Agent\PropertyController;
use App\Http\Controllers\Agent\ProfileController;
use App\Http\Controllers\Agent\MessageController;

Route::middleware(['auth','role:agent'])
    ->prefix('agent')
    ->name('agent.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');

        Route::resource('properties', PropertyController::class);

        Route::get('/profile', [ProfileController::class,'index'])->name('profile');
        Route::post('/profile/update', [ProfileController::class,'update'])->name('profile.update');
        Route::post('/profile/password', [ProfileController::class,'changePassword'])->name('profile.password');

        Route::get('/messages', [MessageController::class,'index'])->name('messages');
    });