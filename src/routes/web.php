<?php

use app\Infrastructure\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', static function () {
    return view('welcome');
});

Route::get('/welcome2', [WelcomeController::class, 'index']);
