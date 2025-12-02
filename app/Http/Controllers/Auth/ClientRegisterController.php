<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller; // ✅ THIS IS MISSING
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ClientRegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('register');
    }

   public function register(Request $request)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'username' => 'required|string|max:255|unique:users,username',
        'email'    => 'required|string|email|max:255|unique:users,email',
        'password' => 'required|string|min:6|confirmed',
    ]);

    // Create the user in `users` table
    $user = User::create([
        'name'     => $request->name,
        'username' => $request->username,
        'email'    => $request->email,
        'password' => Hash::make($request->password),
    ]);

    // Optional: automatically login the user
    Auth::login($user);

    return redirect()->route('login')->with('success', 'Registration successful!');
}
}
