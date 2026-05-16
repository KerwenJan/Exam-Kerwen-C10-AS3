<?php

use \App\Http\Controllers\Client\PlaceController;
use \App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\LocationController;
use Illuminate\Support\Facades\Route;

Route::get('locale/{locale}', [HomeController::class, 'locale'])
    ->name('locale')->where('locale', '[a-z]+');

Route::get('/', [HomeController::class, 'index'])->name('home.index');

Route::controller(PlaceController::class)
    ->prefix('places')
    ->name('places.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{id}', 'show')->name('show');
    });

Route::controller(LocationController::class)
    ->prefix('location')
    ->name('location.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{id}', 'show')->name('show');
    });
