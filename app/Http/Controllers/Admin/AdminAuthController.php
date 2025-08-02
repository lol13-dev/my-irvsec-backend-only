<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{

    // NOT FOR USED

    //PAGE FOR ADMIN LOGIN (done)
    public function loginForm()
    {
        return view ('backend.auth.login');
    }

    //PAGE FOR ADMIN ACCESS (done)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'=> 'required|email',
            'password'=> 'required',
        ]);

        $admin = Admin::where('email', $request->email)->first();
        if ($admin && Hash::check($credentials['password'], $admin->password)) {
            // Simpan login ke session (manual)
            session(['admin_logged_in' => true, 'admin_email' => $admin->email]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['login' => 'Email atau password salah.'])->withInput();
    }

    //PAGE TO DASHBOARD BY ADMIN (done)
    public function dashboard()
    {
        if (!session()->has('admin_logged_in')) {
            return redirect()->route('backend.auth.login');
        }

        return view('backend.dashboard');
    }
    }
