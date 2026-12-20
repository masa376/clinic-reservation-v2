<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\Admin\UserController;


// 職員（ログイン）
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)
        ->name('dashboard');
    Route::resource('reservations', ReservationController::class);
    Route::resource('patients', PatientController::class);

    // 管理者（ログイン + admin）
    Route::middleware('can:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class)->except('show');
    });
});
