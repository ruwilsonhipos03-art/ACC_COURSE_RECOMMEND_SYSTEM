<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Try login with username + password
        if (!Auth::attempt($request->only('username', 'password'))) {
            return response()->json([
                'message' => 'Invalid Username or password.'
            ], 401);
        }

        $user = Auth::user();

        // Create token (Laravel Sanctum)
        $token = $user->createToken('auth_token')->plainTextToken;

        // Prepare user response
        $userData = [
            'id'       => $user->id,
            'username' => $user->username,
            'role'     => $user->role,
        ];

        // If student, include student info
        if ($user->role === 'student' && $user->student) {
            $userData['student'] = [
                'id'             => $user->student->id,
                'student_number' => $user->student->student_number,
                'full_name'      => $user->student->full_name,
            ];
        }

        return response()->json([
            'token' => $token,
            'user'  => $userData
        ]);
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}
