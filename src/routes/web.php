<?php

use App\Infrastructure\Http\Controllers\CreateController;
use App\Infrastructure\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index'])->name('tasks.index');
Route::post('/create', [CreateController::class, 'add'])->name(name: 'tasks.create');
