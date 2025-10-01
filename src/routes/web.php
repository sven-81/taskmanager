<?php

use app\Infrastructure\Http\Controllers\AddController;
use app\Infrastructure\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index']);
Route::get('/add', [AddController::class, 'add']);
