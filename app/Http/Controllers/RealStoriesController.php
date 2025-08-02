<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RealStoriesController extends Controller
{
    public function index() 
    {
        return view('frontend.real-stories.index');
    }
}
