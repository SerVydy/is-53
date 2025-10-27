<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required'],
            'password' => ['required']
        ]);

        if (Auth::attempt($credentials)) {
            session()->regenerate();
            session()->flash('success', 'You have successfully logged in!');
            return to_route('dashboard');
        }
        session()->flash('error', 'Invalid login or password');
        return back();
    }

    public function logout()
    {
        Auth::logout();
        session()->flash('success', 'You have successfully logged out!');
        return redirect()->route('home');
    }
}
