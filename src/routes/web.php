<?php

use App\Infrastructure\Http\Controllers\CreateController;
use App\Infrastructure\Http\Controllers\DeleteController;
use App\Infrastructure\Http\Controllers\EditController;
use App\Infrastructure\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index'])->name('tasks.index');
Route::post('/create', [CreateController::class, 'add'])->name(name: 'tasks.create');
Route::delete('/{id}', [DeleteController::class, 'delete'])->name(name: 'tasks.destroy');
Route::patch('/{id}', [EditController::class, 'changeStatus'])->name(name: 'tasks.edit');
Route::put('/{id}', [EditController::class, 'edit'])->name(name: 'tasks.edit');
