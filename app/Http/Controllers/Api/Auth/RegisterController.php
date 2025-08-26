<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;


class RegisterController extends Controller
{
    public function register(Request $request)
    {
        // Validate inputs
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',  // password_confirmation required
        ]);

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Optionally, log in user or return token here

        return response()->json(['message' => 'User registered successfully', 'user' => $user], 201);
    }
    public function login(Request $request)
{
    // Validate input
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // Find user by email
    $user = User::where('email', $request->email)->first();

    // Check user and password
    if (!$user || !Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect.'],
        ]);
    }

    // Log the user in (needed for Sanctum SPA)
    Auth::login($user);

    // Regenerate session
    $request->session()->regenerate();

    // 🔑 Create personal access token
    $token = $user->createToken('auth_token')->plainTextToken;

    // Determine redirect URL based on role
    if ($user->hasRole('admin')) {
        $redirectUrl = '/admin/dashboard';
    } else if ($user->hasRole('student')) {
        $redirectUrl = '/student/dashboard';
    } else {
        $redirectUrl = '/login';
    }

    // Return response
    return response()->json([
        'message' => 'Login successful',
        'user' => $user->only(['id','name','email']), // safer
        'redirect' => $redirectUrl,
        'token' => $token, // 🔑 send token to frontend
    ]);
}

}
