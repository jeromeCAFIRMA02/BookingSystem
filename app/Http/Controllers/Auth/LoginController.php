<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login'); // your login page
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Check for administrator account
        if ($request->email === 'administrator@gmail.com' && $request->password === 'admin/?123?***') {
            return view('admin'); // redirects to resources/views/admin.blade.php
        }

        // Normal user login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/welcome');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ]);
    }
public function showAdminProfileByUsername()
{
    $authUser = Auth::user();

    if (!$authUser) {
        return redirect('/login')->withErrors(['message' => 'You must be logged in.']);
    }

    // Debug: See if Auth has a username
    // dd($authUser); 

    // Make sure we're searching using the correct field (username)
    $user = User::where('username', $authUser->username)->first();

    if (!$user) {
        return view('adminAccount')->with('user', null);
    }

    return view('adminAccount', compact('user'));
}

public function username()
{
    return 'username';
}


    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/welcome');
    }
}
