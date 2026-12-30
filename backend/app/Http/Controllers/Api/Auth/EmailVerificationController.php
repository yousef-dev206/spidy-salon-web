<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class EmailVerificationController extends Controller
{
    public function verify(User $user, string $hash): JsonResponse
    {
        if (
            $user->pending_email === null
            || ! hash_equals(sha1($user->pending_email), $hash)
        ) {
            return response()->json([
                'message' => 'This email verification link is invalid or expired.',
            ], 403);
        }

        $user->email = $user->pending_email;
        $user->pending_email = null;
        $user->email_verified_at = now();
        $user->save();

        return response()->json([
            'message' => 'Email address updated and verified successfully.',
            'email' => $user->email,
        ]);
    }
}
