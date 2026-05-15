<?php

use \App\Http\Controllers\Client\PhoneController;
use \App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\ElectronicController;
use Illuminate\Support\Facades\Route;

Route::get('locale/{locale}', [HomeController::class, 'locale'])
    ->name('locale')->where('locale', '[a-z]+');

Route::get('/', [HomeController::class, 'index'])->name('home.index');

Route::controller(PhoneController::class)
    ->prefix('phones')
    ->name('phones.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{id}', 'show')->name('show');
    });

Route::controller(ElectronicController::class)
    ->prefix('electronics')
    ->name('electronics.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{id}', 'show')->name('show');
    });