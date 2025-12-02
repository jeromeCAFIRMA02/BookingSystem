<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AccountController extends Controller
{
    public function showProfile()
    {
        $user = Auth::user();

        if (!$user) {
            return view('adminAccount', ['error' => 'User profile could not be loaded.']);
        }

        return view('adminAccount', ['user' => $user]);
    }
}


