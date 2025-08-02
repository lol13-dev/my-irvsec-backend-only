<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TheImpactController extends Controller
{
    public function index() 
    {
        return view('frontend.the-impact.index');
    }
}
