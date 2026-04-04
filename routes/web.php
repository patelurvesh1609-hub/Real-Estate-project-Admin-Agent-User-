<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    return match (auth()->user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'agent' => redirect()->route('agent.dashboard'),
        default => redirect()->route('user.dashboard'),
    };
})->name('home');

Route::get('/features', function () {
    return view('features');
})->name('features.page');


require __DIR__.'/admin.php';
require __DIR__.'/agent.php';
require __DIR__.'/user.php';
use App\Http\Controllers\Admin\AdminController;

Route::prefix('admin')->middleware(['auth','role:admin'])->group(function () {

    Route::get('/agents', [AdminController::class, 'agents'])->name('admin.agents.index');

    Route::get('/users', [AdminController::class, 'users'])->name('admin.users.index');

});

use Illuminate\Support\Facades\Mail;

Route::get('/test-mail', function () {
    Mail::raw('Test email from SmartEstate Portal', function ($msg) {
        $msg->to('patelurvesh1008@gmail.com')
            ->subject('Test Mail');
    });

    return 'Mail Sent!';
});