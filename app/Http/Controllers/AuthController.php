<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // SHOW LOGIN PAGE
    public function showLogin()
    {
        return view('index'); // or change to login if you rename it
    }

    // SHOW REGISTER PAGE
    public function showRegister()
    {
        return view('register'); // your register blade file
    }

    // REGISTER USER
    public function register(Request $request)
    {
        $request->validate([
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,hr,faculty,staff,evaluator,head,dean,director,vp,president,it',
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

    // LOGIN USER
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {

            $user = Auth::user();

            // ROLE REDIRECT
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($user->role === 'hr') {
                return redirect()->route('hr.dashboard');
            }

            if ($user->role === 'faculty') {
                return redirect()->route('faculty.dashboard');
            }

            if ($user->role === 'staff') {
                return redirect()->route('staff.dashboard');
            }

            if ($user->role === 'evaluator') {
                return redirect()->route('evaluator.dashboard');
            }

            if ($user->role === 'dean') {
                return redirect()->route('dean.dashboard');
            }

            if ($user->role === 'head') {
                return redirect()->route('head.dashboard');
            }

            if ($user->role === 'vp') {
                return redirect()->route('vp.dashboard');
            }

            if ($user->role === 'president') {
                return redirect()->route('president.dashboard');
            }

            return redirect('/');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password'
        ]);
    }

    // LOGOUT
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}