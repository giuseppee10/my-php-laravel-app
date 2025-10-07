<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrdiniController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// ORDINI
Route::prefix('ordini')->name('ordini.')->group(function () {
    Route::get('/', [OrdiniController::class, 'index'])->name('index');
    Route::post('/', [OrdiniController::class, 'store'])->name('store');
    Route::put('/{ordine}', [OrdiniController::class, 'update'])->name('update');
    Route::delete('/{ordine}', [OrdiniController::class, 'destroy'])->name('destroy');
});

// CLIENTI
Route::prefix('clienti')->group(function () {
    Route::get('/', [App\Http\Controllers\ClientiController::class, 'index'])->name('clienti.index');
    Route::post('/', [App\Http\Controllers\ClientiController::class, 'store'])->name('clienti.store');
    Route::get('/{cliente}/edit', [App\Http\Controllers\ClientiController::class, 'edit'])->name('clienti.edit');
    Route::put('/{cliente}', [App\Http\Controllers\ClientiController::class, 'update'])->name('clienti.update');
    Route::delete('/{cliente}', [App\Http\Controllers\ClientiController::class, 'destroy'])->name('clienti.destroy');
});

// PRODOTTI
Route::prefix('prodotti')->group(function () {
    Route::get('/', [App\Http\Controllers\ProdottiController::class, 'index'])->name('prodotti.index');
    Route::post('/', [App\Http\Controllers\ProdottiController::class, 'store'])->name('prodotti.store');
    Route::get('/{prodotto}/edit', [App\Http\Controllers\ProdottiController::class, 'edit'])->name('prodotti.edit'); // <—
    Route::put('/{prodotto}', [App\Http\Controllers\ProdottiController::class, 'update'])->name('prodotti.update');
    Route::delete('/{prodotto}', [App\Http\Controllers\ProdottiController::class, 'destroy'])->name('prodotti.destroy');
});