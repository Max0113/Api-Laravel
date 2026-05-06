<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller
{

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',  // unique, not exists
            'password' => 'required|string|min:8|confirmed',   // confirmed = needs password_confirmation field
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),   // always hash passwords
        ]);

        $token = $user->createToken($user->name);  // $user directly, not $user->users()

        return response()->json([
            'status' => 201,
            'token'  => $token->plainTextToken,
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'      => 'required|email|exists:users,email',
            'password'   => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status'  => 401,
                'message' => 'Invalid credentials',
            ], 401);
        }

        $token = $user->createToken($user->name);

        return response()->json([
            'status' => 200,
            'token'  => $token->plainTextToken,
        ], 200);
    }

    public function logout(request $request) {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status'  => 200,
            'message' => 'Logged out successfully',
        ], 200);
    }
}
