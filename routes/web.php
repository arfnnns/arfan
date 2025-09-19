<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Auth\LoginRegisterController;
use App\Http\Controllers\ProfileController;

Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.updatePhoto');
Route::resource('posts', PostController::class);

// Route untuk autentikasi
Route::controller(LoginRegisterController::class)->group(function () {
    // Register
    Route::get('/register', 'register')->name('register');
    Route::post('/register', 'store')->name('register.store');

    // Login
    Route::get('/login', 'login')->name('login');
    Route::post('/login', 'authenticate')->name('login.authenticate');

    // Logout (POST biar aman)
    Route::post('/logout', 'logout')->name('logout');

    // Home/Dashboard setelah login
    Route::get('/home', 'home')->name('home')->middleware('auth');

    Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');

});

// Resource posts hanya bisa diakses user login
Route::resource('posts', PostController::class)->middleware('auth');
