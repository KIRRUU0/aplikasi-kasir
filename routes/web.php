<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Pos;
use App\Livewire\ProductIndex;
use App\Livewire\Report;
use App\Livewire\ExpenseIndex;
use App\Livewire\TransactionHistory;
use App\Livewire\Auth\Login;
use App\Livewire\ShiftClosing;

Route::get('/', Login::class)->name('login');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/kasir', Pos::class);
    Route::get('/shift-closing', ShiftClosing::class);
});

Route::middleware(['auth'])->group(function () {
    Route::get('/barista', \App\Livewire\BaristaDisplay::class);
    Route::get('/products', ProductIndex::class);
    Route::get('/report', Report::class);
    Route::get('/expenses', ExpenseIndex::class);
    Route::get('/transactions', TransactionHistory::class);
});

Route::get('/print-receipt/{transaction}', function (\App\Models\Transaction $transaction) {
    return view('print.receipt', [
        'transaction' => $transaction->load('details.product')
    ]);
})->name('print.receipt');
