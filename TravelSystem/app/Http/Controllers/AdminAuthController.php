<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }

    public function loginPost(Request $request)
    {
        $credentials = $request->only('email','password');

        if (Auth::attempt($credentials)) {

            
            if (auth()->user()->is_admin == 1) {
                return redirect('/admin/dashboard');
            }

            Auth::logout();
            return back()->with('error','Access denied: Not an admin');
        }

        return back()->with('error','Invalid credentials');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/admin-login');
    }
}