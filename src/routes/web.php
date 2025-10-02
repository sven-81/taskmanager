<?php

use App\Infrastructure\Http\Controllers\AddController;
use App\Infrastructure\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index']);
Route::get('/add', [AddController::class, 'add']);
