<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DisplayHelloWorld extends Controller
{
    public function index(): View
    {
        return view('helloworld.index');
    }
}
