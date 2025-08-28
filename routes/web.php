<?php

use Illuminate\Support\Facades\Route;



Route::get(
    '/',
    [\App\Http\Controllers\TodoController::class, 'index']
)->name('todos.index');

Route::post(
    '/todos',
    [\App\Http\Controllers\TodoController::class, 'store']
)->name('todos.store');

Route::delete(
    '/todos/{id}',
    [\App\Http\Controllers\TodoController::class, 'destroy']
)->name('todos.destroy');
