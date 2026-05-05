<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/dashboard-data', [App\Http\Controllers\ApiController::class, 'dashboard'])->name('dashboard.data'); // ← tambah ini

    Route::get('/history', function () {
        return view('history.index');
    })->name('history');

    Route::get('/history/data', [App\Http\Controllers\ApiController::class, 'dashboard'])->name('history.data');

    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/save', [App\Http\Controllers\NotificationController::class, 'save'])->name('notifications.save');

});

require __DIR__.'/auth.php';