<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;

class ClientTableController extends Controller
{
    public function index()
    {
        $appointments = Appointment::all();
        return view('clientstbl', compact('appointments'));
    }
}
