<?php

use App\Http\Controllers\Admin\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')
    ->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });

Route::middleware('guest')
    ->group(function () {
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
        Route::get('/login', [AuthController::class, 'show'])->name('login');
    });



