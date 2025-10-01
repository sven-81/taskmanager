<?php

namespace app\Infrastructure\Http\Controllers;

class WelcomeController extends Controller
{
    public function index()
    {
        return view('welcome2');
    }
}
