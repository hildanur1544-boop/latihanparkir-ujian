<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\VehicleTypeController;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return view('welcome');
});


Route::resource('locations', LocationController::class);

Route::resource('vehicle-types', VehicleTypeController::class);

Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
Route::get('/transactions/{id}/exit', [TransactionController::class, 'edit'])->name('transactions.exit');
Route::put('/transactions/{id}', [TransactionController::class, 'update'])->name('transactions.update');