<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class CustomLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('admin'); // the login form you provided
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        // Find the user by username
        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            // User found and password matches
            Auth::login($user); // logs in the user

            // Check the user's ID for redirection
            if ($user->username === 'superadmin') {
                return redirect()->route('superadmin.page');
            } elseif ($user->username  === 'admin') {
                return redirect()->route('admindashboard.page');
            } else {
                return redirect('/welcome');
            }

        } else {
            return back()->withErrors(['username' => 'Invalid username or password.']);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/login'); // or wherever you want to redirect after logout
    }
}
