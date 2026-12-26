<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/belum-lunas', [DashboardController::class, 'unpaid'])->name('transactions.unpaid');
Route::get('/riwayat-lunas', [DashboardController::class, 'history'])->name('transactions.history');
Route::post('/chat', ChatController::class)->name('chat');
Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
Route::post('/transactions/{transaction}/payments', [TransactionController::class, 'pay'])->name('transactions.pay');
Route::post('/transactions/{transaction}/mark-paid', [TransactionController::class, 'markPaid'])->name('transactions.mark-paid');
