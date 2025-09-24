<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page with navigation to gallery and viewers
     */
    public function index()
    {
        return view('home-simple');
    }
}
