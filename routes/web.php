<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware(['role:hr'])->group(function () {
        Route::post('/employees', [DashboardController::class, 'storeEmployee'])->name('employees.store');
        Route::delete('/employees/{employee}', [DashboardController::class, 'destroyEmployee'])->name('employees.destroy');
        Route::get('/attendances', [DashboardController::class, 'showAttendances'])->name('attendances.index');
        Route::post('/attendances', [DashboardController::class, 'storeAttendance'])->name('attendances.store');
        Route::delete('/attendances/{attendance}', [DashboardController::class, 'destroyAttendance'])->name('attendances.destroy');
    });

    Route::middleware(['role:finansial'])->group(function () {
        Route::post('/payrolls', [DashboardController::class, 'storePayroll'])->name('payrolls.store');
        Route::get('/payrolls/{payroll}/slip', [DashboardController::class, 'downloadSlip'])->name('payrolls.slip');
        Route::get('/payrolls/{payroll}/send-whatsapp', [DashboardController::class, 'sendSlipToWhatsapp'])->name('payrolls.send-whatsapp');
        Route::get('/employees/{employee}/latest-attendance', [DashboardController::class, 'getLatestAttendance'])->name('employees.latest-attendance');
    });
});
