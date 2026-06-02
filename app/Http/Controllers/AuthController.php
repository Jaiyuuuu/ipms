<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('index');
    }

    public function showRegister()
    {
        return view('register'); 
    }

    public function register(Request $request)
    {
        // STRICT VALIDATION: Removed vp and president
        $request->validate([
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,hr,faculty,staff,evaluator,head,dean,director,it',
        ]);

        $fullName = trim($request->firstName.' '.$request->lastName);

        User::create([
            'name' => $fullName,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('login')->with('success', 'Account created successfully');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Secure Authentication Attempt
        if (Auth::attempt($credentials)) {
            
            // Prevent Session Fixation
            $request->session()->regenerate();

            // Delegate role redirection strictly to routes/web.php
            return redirect()->intended('dashboard');
        }

        // Generic error to prevent Username Enumeration attacks
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.'
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }
}