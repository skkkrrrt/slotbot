<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Mail; // Import Mail
use App\Mail\BookingConfirmed;         // Import the Mailable
use Carbon\Carbon;

class BookingController extends Controller
{
    // 1. PUBLIC: Get all bookings (for the calendar to gray them out)
    public function index()
    {
        return Booking::where('status', 'confirmed')
            ->select('id', 'start_time as start', 'end_time as end')
            ->get();
    }

    // 2. PROTECTED: Create a new booking + Send Email
    public function store(Request $request)
    {
        // 1. Validation
        $validated = $request->validate([
            'start_time' => 'required|date|after:now',
            'end_time'   => 'required|date|after:start_time',
        ]);

        // --- NEW: BUSINESS HOURS LOGIC ---
        $start = Carbon::parse($validated['start_time']);
        $end = Carbon::parse($validated['end_time']);

        // Rule: Must be between 09:00 (9 AM) and 21:00 (9 PM)
        if ($start->hour < 9 || $end->hour > 21 || ($end->hour == 21 && $end->minute > 0)) {
            return response()->json(['message' => 'We are open from 9:00 AM to 9:00 PM only.'], 422);
        }
        // ---------------------------------

        // 2. Availability Check
        if (!Booking::isSlotAvailable($validated['start_time'], $validated['end_time'])) {
            return response()->json(['message' => 'Slot taken!'], 409);
        }

        // 3. Create Booking
        $booking = Booking::create([
            'user_id' => $request->user()->id, 
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'status' => 'confirmed'
        ]);

        // Email logic (try/catch)...
        try {
            Mail::to($request->user()->email)->send(new BookingConfirmed($booking));
        } catch (\Exception $e) {}

        return response()->json($booking, 201);
    }

    // 3. PROTECTED: Get only the logged-in user's bookings
    public function myBookings(Request $request)
    {
        return $request->user()->bookings()
            ->orderBy('start_time', 'desc')
            ->get();
    }

    // 4. PROTECTED: Cancel a booking
    public function destroy(Request $request, $id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $booking->delete();

        return response()->json(['message' => 'Booking cancelled']);
    }
}