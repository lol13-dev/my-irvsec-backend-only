<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SuccessController extends Controller
{
    public function showSuccessPage()
    {
        return view('frontend.success.index');
    }
}
