<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        if(auth()->check()) {
            return redirect('dashboard');
        }
        
        if ($request->isMethod('get')) {
            return view('auth.login');
        }

        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {

            return redirect()->back()->withInput()->with('error', 'Incorrect Email or Password');
        }

        return redirect('dashboard');
    }

    public function logout()
    {
        Session::flush();
        Auth::logout();

        return redirect('/');
    }
}
