<?php

namespace App\Infrastructure\Http\Controllers;

use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class AddController extends Controller
{
    public function add(): Factory|View
    {
//todo call Usecase
        print "call Usecase";

        return view('add');
    }
}
