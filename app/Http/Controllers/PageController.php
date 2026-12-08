<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function menu(): View
    {
        return view('menu');
    }

    public function order(): View
    {
        return view('order');
    }

    public function reservation(): View
    {
        return view('reservation');
    }
}
