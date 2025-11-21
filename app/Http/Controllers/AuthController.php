<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Logic for handling login
        // Validate the request, authenticate the user, etc.
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // Authentication passed...
            $request->session()->regenerate();
            return redirect()->route('dashboard')->with('message', 'You have been logged in successfully.');
        }

        return back()->withErrors([
            'email' => 'Email or password is incorrect! Please try again later',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        // Logic for handling logout
        // Invalidate the session, redirect to login page, etc.
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('message', 'You have been logged out successfully.');
    }
}
