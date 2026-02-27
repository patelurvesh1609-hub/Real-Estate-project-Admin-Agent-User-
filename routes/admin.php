<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Controllers
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SettingController;

use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\GalleryController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth','role:admin'])
    ->group(function () {

    /*
    |--------------------------------------------------
    | Dashboard
    |--------------------------------------------------
    */
    Route::get('/dashboard', [AdminDashboardController::class,'index'])
        ->name('dashboard');


    /*
    |--------------------------------------------------
    | Profile
    |--------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class,'edit'])
        ->name('profile.edit');

    Route::post('/profile', [ProfileController::class,'update'])
        ->name('profile.update');


    /*
    |--------------------------------------------------
    | Change Password
    |--------------------------------------------------
    */
    Route::get('/password', [ProfileController::class,'passwordForm'])
        ->name('password.edit');

    Route::post('/password/update', [ProfileController::class,'updatePassword'])
        ->name('password.update');


    /*
    |--------------------------------------------------
    | Settings
    |--------------------------------------------------
    */
    Route::get('/settings', [SettingController::class,'index'])
        ->name('settings.index');

    Route::post('/settings', [SettingController::class,'update'])
        ->name('settings.update');


    /*
    |--------------------------------------------------
    | Resources (CRUD)
    |--------------------------------------------------
    */

    Route::resource('tags', TagController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('posts', PostController::class);
    Route::resource('features', FeatureController::class);
    Route::resource('properties', PropertyController::class);
    Route::resource('sliders', SliderController::class);
    Route::resource('testimonials', TestimonialController::class);
    Route::resource('galleries', GalleryController::class);

});