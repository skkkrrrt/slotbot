<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'app');

// Temporary Email Preview Route
Route::get('/preview-email', function () {
    // Fake a booking for the preview
    $fakeBooking = new \App\Models\Booking();
    $fakeBooking->start_time = now()->addDay();
    $fakeBooking->end_time = now()->addDay()->addHours(2);
    $fakeBooking->user = (object) ['name' => 'Sriyut Srivas']; // Mock User

    return new \App\Mail\BookingConfirmed($fakeBooking);
});