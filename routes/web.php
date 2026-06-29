<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('todos.index'));

Route::prefix('todos')->name('todos.')->group(function () {
    Route::get('/', [TodoController::class, 'index'])->name('index');
    Route::post('/', [TodoController::class, 'store'])->name('store');
    Route::put('/{id}', [TodoController::class, 'update'])->name('update');
    Route::patch('/{id}/toggle', [TodoController::class, 'toggle'])->name('toggle');
    Route::delete('/{id}', [TodoController::class, 'destroy'])->name('destroy');
});
