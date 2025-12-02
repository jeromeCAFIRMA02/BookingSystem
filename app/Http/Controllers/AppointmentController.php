<?php

namespace App\Http\Controllers;

use App\Models\Appointment;      
use App\Models\AppointmentSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;



class AppointmentController extends Controller
{
 public function store(Request $request)
{
    $validated = $request->validate([
        'fullname' => 'required|string|max:255',
        'address' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'consulting' => 'required|string',
        'status_approval' => 'required|string',
    ]);

    // Temporarily store to session
    foreach ($validated as $key => $value) {
        session([$key => $value]);
    }

     return redirect()->route('getsched');
}




       public function storeAvailability(Request $request)
{
    $availability = $request->input('availability');
        dd('Controller hit!', $request->all()); // <== TEST LINE

    // Validate structure
    if (!is_array($availability)) {
        return response()->json(['status' => 'error', 'message' => 'Invalid input format'], 400);
    }

    // Log incoming availability payload
    \Log::info('Availability payload:', $availability);

    try {
        foreach ($availability as $slot) {
            if (!isset($slot['date']) || !isset($slot['time'])) {
                return response()->json(['status' => 'error', 'message' => 'Invalid slot format'], 400);
            }

            \App\Models\AppointmentSlot::create([
                'date' => $slot['date'],
                'time' => $slot['time']
            ]);
        }

        return response()->json(['status' => 'success']);
    } catch (\Exception $e) {
        \Log::error('Slot save failed: ' . $e->getMessage());
        return response()->json(['status' => 'error', 'message' => 'Server Error'], 500);
    }
}

public function deleteAvailability(Request $request)
{
    $request->validate([
        'date' => 'required|date',
        'time' => 'required|string',
    ]);

    try {
        $deleted = DB::table('appointment_slots')
            ->where('date', $request->date)
            ->where('time', $request->time)
            ->delete();

        if ($deleted) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'not_found'], 404);
        }
    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
}
public function accept($id)
{
    $appointment = Appointment::find($id);

    if (!$appointment) {
        return response()->json(['status' => 'error', 'message' => 'Not found'], 404);
    }

    $appointment->status = 'accepted';
    $appointment->save();

    return response()->json(['status' => 'success']);
}
public function finalizeAppointment(Request $request)
{
    $request->validate([
        'fullname' => 'required|string',
        'address' => 'required|string',
        'phone' => 'required|string',
        'consulting' => 'required|string',
        'schedule_date' => 'required|date',
        'schedule_time' => 'required|string',
        'status_approval' => 'required|string',
        'id_front' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        'id_back' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // Store uploaded images
    $frontImagePath = $request->file('id_front')->store('ids', 'public');
    $backImagePath = $request->file('id_back')->store('ids', 'public');

    // Save to database
    \App\Models\Appointment::create([
        'fullname' => $request->fullname,
        'address' => $request->address,
        'phone' => $request->phone,
        'consulting' => $request->consulting,
        'selected_date' => $request->schedule_date,
        'selected_time' => $request->schedule_time,
        'term_status' => $request->status_approval,
        'id_front' => $frontImagePath,
        'id_back' => $backImagePath,
        'appointment_approval' => 'pending' // default
    ]);

    return redirect()->route('welcome')->with('success', 'Appointment submitted successfully');
}



public function storeStep1(Request $request)
{
    // Validate the input fields from Step 1
    $validated = $request->validate([
        'fullname' => 'required|string|max:255',
        'address' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'consulting' => 'required|string',
        'status_approval' => 'required|string',
    ]);

    // Store the validated data in session to pass to the next step
    foreach ($validated as $key => $value) {
        session([$key => $value]);
    }

    // Redirect to the schedule selection page
    return redirect()->route('getsched');
}
public function showFinalizePage(Request $request)
{
    $date = $request->query('date');
    $time = $request->query('time');

    // Retrieve session data
    $fullname = session('fullname');
    $address = session('address');
    $phone = session('phone');
    $consulting = session('consulting');
    $status_approval = session('status_approval');

    return view('FinalizeAppointment', compact(
        'date',
        'time',
        'fullname',
        'address',
        'phone',
        'consulting',
        'status_approval'
    ));
}

public function showApprovedAppointments()
{
    $appointments = Appointment::where('appointment_approval', 'approved')->get();
    return view('adminAcceptedRequest', compact('appointments'));
}
public function denyAppointment($id)
{
    $appointment = Appointment::findOrFail($id);
    $appointment->appointment_approval = 'denied';
    $appointment->save();

    return redirect()->back()->with('success', 'Appointment denied successfully.');
}
public function delete($id)
{
    Appointment::destroy($id);
    return back()->with('success', 'Appointment removed.');
}

public function reaccept($id)
{
    $appointment = Appointment::findOrFail($id);
    $appointment->appointment_approval = 'approved';
    $appointment->save();

    return back()->with('success', 'Appointment re-accepted.');
}
public function showDenied()
{
    $appointments = Appointment::where('appointment_approval', 'denied')->get();
    return view('adminDeniedRequest', compact('appointments'));
}
public function approve($id)
{
    $appointment = Appointment::findOrFail($id);
    $appointment->appointment_approval = 'approved';
    $appointment->save();

    return redirect()->back()->with('success', 'Appointment approved successfully.');
}

public function show($id)
{
    $appointment = Appointment::findOrFail($id);
    return response()->json($appointment);
}

public function update(Request $request, $id)
{
    $appointment = Appointment::findOrFail($id);

    $request->validate([
        'fullname' => 'required|string',
        'address' => 'required|string',
        'phone' => 'required|string',
        'consulting' => 'required|string',
        'selected_date' => 'required|date',
        'selected_time' => 'required|string',
        'term_status' => 'required|string',
    ]);

    $appointment->update([
        'fullname' => $request->fullname,
        'address' => $request->address,
        'phone' => $request->phone,
        'consulting' => $request->consulting,
        'selected_date' => $request->selected_date,
        'selected_time' => $request->selected_time,
        'term_status' => $request->term_status,
    ]);

    return response()->json(['success' => true, 'message' => 'Appointment updated successfully.']);
}
public function newStore(Request $request)
{
    $request->validate([
        'fullname' => 'required|string|max:255',
        'address' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'consulting' => 'required|string',
        'selected_date' => 'required|date',
        'selected_time' => 'required|string',
        'term_status' => 'required|string',
        'id_front' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        'id_back' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $frontImage = $request->file('id_front')->store('ids', 'public');
    $backImage = $request->file('id_back')->store('ids', 'public');

    Appointment::create([
        'fullname' => $request->fullname,
        'address' => $request->address,
        'phone' => $request->phone,
        'consulting' => $request->consulting,
        'selected_date' => $request->selected_date,
        'selected_time' => $request->selected_time,
        'term_status' => $request->term_status,
        'id_front' => $frontImage,
        'id_back' => $backImage,
        'appointment_approval' => 'pending',
    ]);

    return redirect()->back()->with('success', 'Client added successfully!');
}


}