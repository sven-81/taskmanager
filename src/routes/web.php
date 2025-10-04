<?php

use App\Infrastructure\Http\Controllers\CreateController;
use App\Infrastructure\Http\Controllers\DeleteController;
use App\Infrastructure\Http\Controllers\EditController;
use App\Infrastructure\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index'])->name('tasks.index');
Route::post('/tasks', [CreateController::class, 'create'])->name(name: 'tasks.create');
Route::patch('/tasks/{id}/status', [EditController::class, 'changeStatus'])->name(name: 'tasks.status');
Route::put('/tasks/{id}', [EditController::class, 'edit'])->name(name: 'tasks.edit');
Route::delete('/tasks/{id}', [DeleteController::class, 'delete'])->name(name: 'tasks.delete');
