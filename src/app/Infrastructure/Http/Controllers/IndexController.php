<?php

namespace app\Infrastructure\Http\Controllers;

use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class IndexController extends Controller
{
    public function index(): Factory|View
    {


        return view('index');
    }
}
