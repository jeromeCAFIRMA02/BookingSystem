<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\AppointmentSlot;

class AppointmentSlotController extends Controller
{
 public function store(Request $request)
{
    \Log::info('Incoming availability:', ['data' => $request->all()]);

    $availability = $request->input('availability');

    if (!is_array($availability)) {
        return response()->json(['status' => 'error', 'message' => 'Invalid input format'], 400);
    }

    try {
        // Step 1: Get date from first slot and delete all existing slots for that date
        $date = $availability[0]['date'] ?? null;
        if ($date) {
            AppointmentSlot::where('date', $date)->delete();
        }

        // Step 2: Create new slots
        foreach ($availability as $slot) {
            $newSlot = AppointmentSlot::create([
                'date' => $slot['date'],
                'time' => $slot['time'],
                'booked' => false // <-- make sure it's explicitly set
            ]);


            \Log::info('Slot saved:', $newSlot->toArray());
        }

        return response()->json(['status' => 'success']);
    } catch (\Exception $e) {
        \Log::error('Slot save failed: ' . $e->getMessage());
        return response()->json(['status' => 'error', 'message' => 'Server Error'], 500);
    }
}



    public function index()
{
    return response()->json(AppointmentSlot::all());
}

    public function destroy(Request $request)
{
    $request->validate([
        'date' => 'required|date',
        'time' => 'required|string',
    ]);

    AppointmentSlot::where('date', $request->date)
                   ->where('time', $request->time)
                   ->delete();

    return response()->json(['status' => 'deleted']);
}
public function deleteAvailability(Request $request)
{
    $request->validate([
        'date' => 'required|date',
        'time' => 'required|string',
    ]);

    $deleted = DB::table('appointment_slots')
        ->where('date', $request->date)
        ->where('time', $request->time)
        ->delete();

    if ($deleted) {
        return response()->json(['status' => 'success']);
    } else {
        return response()->json(['status' => 'failed'], 404);
    }
}
public function update(Request $request, $id)
{
    $request->validate([
        'time' => 'required|string',
    ]);

    $slot = AppointmentSlot::find($id);

    if (!$slot) {
        return response()->json(['status' => 'error', 'message' => 'Slot not found'], 404);
    }

    $slot->time = $request->time;
    $slot->save();

    return response()->json(['status' => 'success']);
}

public function destroyById($id)
{
    $slot = AppointmentSlot::find($id);

    if (!$slot) {
        return response()->json(['status' => 'error', 'message' => 'Slot not found'], 404);
    }

    $slot->delete();

    return response()->json(['status' => 'success']);
}
public function getAvailableTimes($date)
{
    $slots = DB::table('appointment_slots')
        ->whereDate('date', $date)
        ->select('time', DB::raw('COUNT(*) as total'), DB::raw('SUM(CASE WHEN booked = 0 THEN 1 ELSE 0 END) as available_slots'))
        ->groupBy('time')
        ->orderBy('time')
        ->get();

    return response()->json($slots);
}

public function bookSlot(Request $request)
{
    $request->validate([
        'date' => 'required|date',
        'time' => 'required|string'
    ]);

    $slot = AppointmentSlot::where('date', $request->date)
        ->where('time', $request->time)
        ->where('booked', false)
        ->first();

    if ($slot) {
        $slot->booked = true;
        $slot->save();
        return response()->json(['status' => 'success']);
    }

    return response()->json(['status' => 'error', 'message' => 'Slot already booked']);
}
public function unbookSlot(Request $request)
{
    $request->validate([
        'date' => 'required|date',
        'time' => 'required|string',
    ]);

    $slot = AppointmentSlot::where('date', $request->date)
        ->where('time', $request->time)
        ->where('booked', true)
        ->first();

    if ($slot) {
        $slot->booked = false;
        $slot->save();
        return response()->json(['status' => 'success']);
    }

    return response()->json(['status' => 'error', 'message' => 'Slot not found or not booked'], 404);
}


}
