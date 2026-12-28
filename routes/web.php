<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\RepaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TontineGroupController;

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/statement', [DashboardController::class, 'statement'])->name('statement'); // Print-friendly ledger summary.
});

Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/people', [PersonController::class, 'index'])->name('people.index');
    Route::post('/people', [PersonController::class, 'store'])->name('people.store');

    Route::get('/debts', [DebtController::class, 'index'])->name('debts.index');
    Route::post('/debts', [DebtController::class, 'store'])->name('debts.store');
    Route::post('/debts/{debt}/repayments', [RepaymentController::class, 'store'])->name('repayments.store');

    Route::get('/tontines', [TontineGroupController::class, 'index'])->name('tontines.index'); // List owner/member cycles.
    Route::post('/tontines', [TontineGroupController::class, 'store'])->name('tontines.store'); // Create new cycle.
    Route::post('/tontines/{group}/members/{member}/status', [TontineGroupController::class, 'updateContributionStatus']) // Toggle member status.
        ->name('tontines.status');
});