<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Notifications\VerifyChangedEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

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
        $validatedData = $request->validated();
        $requestedEmail = $validatedData['email'] ?? null;
        $emailVerificationRequired = $requestedEmail !== null && $requestedEmail !== $user->email;
        unset($validatedData['email']);

        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $validatedData['avatar'] = $avatarPath;
        }

        $user->update($validatedData);

        if ($emailVerificationRequired) {
            $user->pending_email = $requestedEmail;
            $user->save();

            Notification::route('mail', $requestedEmail)
                ->notify(new VerifyChangedEmail($user->id, $requestedEmail));
        } elseif (array_key_exists('email', $request->validated())) {
            $user->pending_email = null;
            $user->save();
        }

        return response()->json([
            'message' => $emailVerificationRequired
                ? 'Profile updated. Verify the new email address to apply the change.'
                : 'Profile updated successfully',
            'email_verification_required' => $emailVerificationRequired,
            'pending_email' => $emailVerificationRequired ? $requestedEmail : null,
            'user' => new UserResource($user),
        ]);
    }
}
