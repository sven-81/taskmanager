<?php

use App\Infrastructure\Http\Controllers\AddController;
use App\Infrastructure\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index']);
Route::post('/add', [AddController::class, 'add'])->name(name: 'add');
