<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedScheduleController;
use App\Http\Controllers\FlockController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VaccinationScheduleController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'create'])->name('login');
    Route::post('login', [AuthController::class, 'store'])->middleware('throttle:6,1');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::resource('flocks', FlockController::class)->except('show');
    Route::resource('feed', FeedScheduleController::class)->except('show');
    Route::post('feed/{feed}/complete', [FeedScheduleController::class, 'complete'])->name('feed.complete');

    Route::resource('vaccinations', VaccinationScheduleController::class)->except('show');
    Route::post('vaccinations/{vaccination}/complete', [VaccinationScheduleController::class, 'complete'])->name('vaccinations.complete');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');

    Route::middleware('role:super_admin')->group(function () {
        Route::resource('users', UserController::class)->except('show');
    });
});
