<?php

use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PortfolioAdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio');
Route::post('/contact', [PortfolioController::class, 'sendMessage'])->name('portfolio.contact');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [PortfolioAdminController::class, 'showLogin'])->name('login');
    Route::post('/login', [PortfolioAdminController::class, 'login'])->middleware('throttle:5,1')->name('authenticate');

    Route::middleware('isAdmin')->group(function () {
        Route::get('/', [PortfolioAdminController::class, 'dashboard'])->name('dashboard');
        Route::put('/', [PortfolioAdminController::class, 'update'])->name('update');
        Route::post('/logout', [PortfolioAdminController::class, 'logout'])->name('logout');
    });
});
