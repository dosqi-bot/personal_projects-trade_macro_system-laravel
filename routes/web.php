<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Journal\TradingJournalController;
use App\Http\Controllers\Macro\MacroController;

// Route Dashboard Utama
Route::get('/', [MacroController::class, 'dashboard'])->name('macro.dashboard');
Route::get('/dashboard', [MacroController::class, 'dashboard'])->name('macro.dashboard');


Route::get('/', function () {
    return redirect()->route('journal.index');
});


Route::prefix('journal')->group(function () {
    Route::get('/{id}/close', [TradingJournalController::class, 'close'])->name('journal.close');
    Route::patch('/{id}/update', [TradingJournalController::class, 'update'])->name('journal.update');
    Route::get('/', [TradingJournalController::class, 'index'])->name('journal.index');
    Route::get('/create', [TradingJournalController::class, 'create'])->name('journal.create');
    Route::post('/store', [TradingJournalController::class, 'store'])->name('journal.store');
    Route::get('/journal/{id}/edit', [TradingJournalController::class, 'edit'])->name('journal.edit');
    Route::patch('/journal/{id}', [TradingJournalController::class, 'update'])->name('journal.update');
});

Route::prefix('macro')->group(function () {
    Route::get('/', [MacroController::class, 'index'])->name('macro.index');
    Route::get('/{slug}', [MacroController::class, 'detail'])->name('macro.detail');
});

// Route Macro Analysis
Route::prefix('macro')->group(function () {
    Route::get('/', [MacroController::class, 'index'])->name('macro.index');
    Route::get('/{slug}', [MacroController::class, 'detail'])->name('macro.detail');
});
