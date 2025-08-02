<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ParentalGuideController extends Controller
{
    public function index() 
    {
        return view('frontend.parental-guide.index');
    }
}
