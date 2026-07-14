<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class WhyUsController extends Controller
{
    public function index(): View
    {
        return view('pages.why-us');
    }
}
