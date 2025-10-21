<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ServicesController extends Controller
{
    /**
     * Display the services page.
     */
    public function index(): View
    {
        return view('pages.services');
    }
}
