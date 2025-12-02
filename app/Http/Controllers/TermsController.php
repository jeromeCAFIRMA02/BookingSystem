<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TermsController extends Controller
{
    public function accept(Request $request)
{
    $user = Auth::user();

    DB::table('termslogtbl')->insert([
        'name' => $user->name,
        'status' => 'approved',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Redirect to appointment1 with approval status in session
    return redirect()->route('appointment1')->with('status_approval', 'approved');
}

}
