<?php



namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AdminAccountController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        return view('adminAccount', compact('user'));
    }

    public function update(Request $request)
{
    $request->validate([
        'username' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'password' => 'nullable|string|min:6',
    ]);

    $user = Auth::user();

    $user->username = $request->username;
    $user->email = $request->email;

    if ($request->filled('password')) {
        $user->password = \Hash::make($request->password);
    }

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('profile_images', 'public');
        $user->image = $imagePath;
    }

    $user->save();

    return redirect()->route('adminAccount')->with('success', 'Account updated successfully.');
}

}

