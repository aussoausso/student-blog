<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Middleware\EnsureUserIsAdmin;

Route::get('/', fn() => view('home'))->name('home');

Route::resource('posts', PostController::class);

Route::middleware(['auth', EnsureUserIsAdmin::class])->group(function () {
    Route::get('/admin', function () {
        return 'Welcome, Admin!';
    })->name('admin.dashboard');
});