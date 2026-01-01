<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;

// --- PUBLIC ROUTES (No Token Needed) ---
// Put this with the PUBLIC routes (top of file)
Route::get('/bookings', [BookingController::class, 'index']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/check-availability', [BookingController::class, 'checkAvailability']); // Anyone can check the calendar

// --- PROTECTED ROUTES (Token REQUIRED) ---
// "auth:sanctum" acts as a bouncer. If no valid token, it rejects you (401 Unauthorized).
Route::group(['middleware' => ['auth:sanctum']], function () {  

    Route::put('/profile', [App\Http\Controllers\AuthController::class, 'updateProfile']);
    // --- ADMIN ROUTES ---
    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('/admin/stats', [App\Http\Controllers\AdminController::class, 'stats']);
    Route::get('/admin/bookings', [App\Http\Controllers\AdminController::class, 'allBookings']);
    Route::delete('/admin/bookings/{id}', [App\Http\Controllers\AdminController::class, 'destroy']);
    // --- NEW ROUTE ---
    Route::get('/admin/users', [App\Http\Controllers\AdminController::class, 'users']);
});
    
    // Create Booking (Now requires knowing WHO you are)
    Route::post('/bookings', [BookingController::class, 'store']);

    // --- NEW: Get MY bookings (For the Dashboard List) ---
    Route::get('/my-bookings', [BookingController::class, 'myBookings']);
    
    // --- NEW: Cancel a booking (Delete) ---
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy']);
      
    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Get My Profile
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});