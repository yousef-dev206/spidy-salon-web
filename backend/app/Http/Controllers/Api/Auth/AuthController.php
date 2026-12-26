<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $validatedData = $request->validated();

        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => bcrypt($validatedData['password']),
            'phone' => $validatedData['phone'] ?? null,
            'role' => $validatedData['role'] ?? 'customer',
            'avatar' => $validatedData['avatar'] ?? null,
        ]);

        return response()->json([
            'message' => 'User registered successfully',
            'user' => new UserResource($user),
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        $validatedData = $request->validated();

        if (!Auth::attempt($validatedData)) {
            return response()->json([
                'message' => 'Invalid credentials',
            ], 401);
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => new UserResource($user),
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }
    public function profile(Request $request)
    {
        return response()->json([
            'message' => 'Profile retrieved successfully',
            'user' => new UserResource($request->user()),
        ]);
    }
    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = $request->user();
        // echo "User ID: " . $user->id; // Debugging line to check if the user is retrieved correctly
        echo "Request Data: " . json_encode($request->all()); // Debugging line to check the request data
        $validatedData = $request->validated();

        if ($request->hasFile('avatar')) {
            // Handle avatar upload logic here
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $validatedData['avatar'] = $avatarPath;
        }

        $user->update($validatedData);
        // echo "User updated: " . json_encode($user); // Debugging line to check if the user is updated correctly
        // echo "Validated Data: " . json_encode($validatedData); // Debugging line to check the validated data
        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => new UserResource($user),
        ]);
    }
}
