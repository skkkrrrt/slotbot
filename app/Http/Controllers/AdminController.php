<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\User;

class AdminController extends Controller
{
    // 1. Get Dashboard Stats (Total Users, Bookings, etc.)
    public function stats()
    {
        return response()->json([
            'total_users' => User::count(),
            'total_bookings' => Booking::count(),
            'active_bookings' => Booking::where('start_time', '>', now())->count(),
        ]);
    }

    // 2. Get ALL Bookings (The "Master List")
    public function allBookings()
    {
        // We include 'user' info so we know WHO booked the slot
        return Booking::with('user:id,name,email')
            ->orderBy('start_time', 'desc')
            ->get();
    }

    // 3. Admin Delete (Force delete ANY booking)
    public function destroy($id)
    {
        Booking::destroy($id);
        return response()->json(['message' => 'Booking removed by Admin']);
    }

    // NEW: Get All Users for the list view when we click on buttons
    public function users()
    {
        return User::select('id', 'name', 'email', 'created_at', 'is_admin')->get();
    }
}