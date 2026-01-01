<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // 1. REGISTER (Create new user + Issue Token)
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email', // Check DB for duplicates
            'password' => 'required|string|min:6'
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // NEVER save plain text passwords
        ]);

        // Create the Digital Key
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'User registered!',
            'token' => $token, // User needs this to do anything else
            'user' => $user
        ], 201);
    }

    // 2. LOGIN (Verify user + Issue Token)
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        // Check if user exists AND password matches hash
        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials provided.'],
            ]);
        }

        // Issue a NEW token (Users can have multiple devices)
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'user' => $user
        ]);
    }

    // 3. LOGOUT (Destroy Token)
    public function logout(Request $request)
    {
        // Delete ONLY the token used for this request (Logging out of one device)
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }

    // Update Profile (Name, Email, Password)
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed', // Optional
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        // Only hash and update password if provided
        if (!empty($validated['password'])) {
            $user->password = \Illuminate\Support\Facades\Hash::make($validated['password']);
        }

        $user->save();

        return response()->json(['message' => 'Profile updated!', 'user' => $user]);
    }
}