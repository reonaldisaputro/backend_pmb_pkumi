<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Models\Enumeration;
use Illuminate\Auth\Events\Registered;
use App\Helpers\ResponseFormatter;

class AuthController extends Controller
{

    public function register(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'username' => 'required|string|max:100|unique:users',
                'password' => 'required|string|min:6|confirmed',
            ]);

            $role = Enumeration::where('code', 'STD')->first();

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role_id' => $role?->id ?? 2,
            ]);

            // 🔹 Trigger event agar email verifikasi dikirim otomatis
            event(new Registered($user));

            return ResponseFormatter::success(
                null,
                'Registration successful. Please verify your email before login.'
            );
        } catch (\Exception $e) {
            return ResponseFormatter::error(
                ['error' => $e->getMessage()],
                'Registration failed',
                500
            );
        }
    }

    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|string',
                'password' => 'required|string',
            ]);

            $user = User::where('email', $request->email)
                        ->orWhere('username', $request->email)
                        ->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                return ResponseFormatter::error(
                    null,
                    'Invalid credentials.',
                    401
                );
            }

            if (is_null($user->email_verified_at)) {
                return ResponseFormatter::error(
                    null,
                    'Please verify your email before logging in.',
                    403
                );
            }

            if (!$user->is_active) {
                return ResponseFormatter::error(
                    null,
                    'Account inactive.',
                    403
                );
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return ResponseFormatter::success([
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $user,
            ], 'Login successful');
        } catch (\Exception $e) {
            return ResponseFormatter::error(
                ['error' => $e->getMessage()],
                'Login failed',
                500
            );
        }
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->tokens()->delete();

            return ResponseFormatter::success(
                null,
                'Logged out successfully'
            );
        } catch (\Exception $e) {
            return ResponseFormatter::error(
                ['error' => $e->getMessage()],
                'Logout failed',
                500
            );
        }
    }

    public function profile(Request $request)
    {
        try {
            $user = $request->user()->load('role');

            return ResponseFormatter::success(
                $user,
                'Fetch current user success'
            );
        } catch (\Exception $e) {
            return ResponseFormatter::error(
                ['error' => $e->getMessage()],
                'Fetch current user failed',
                500
            );
        }
    }

    public function verifyEmail($id, $hash, Request $request)
    {
        try {
            $user = User::findOrFail($id);

            // Pastikan hash valid
            if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
                return ResponseFormatter::error(null, 'Invalid verification link.', 400);
            }

            // Tandai email sudah diverifikasi jika belum
            if (! $user->hasVerifiedEmail()) {
                $user->markEmailAsVerified();
            }

            return ResponseFormatter::success(null, 'Email verified successfully.');
        } catch (\Exception $e) {
            return ResponseFormatter::error(
                ['error' => $e->getMessage()],
                'Email verification failed.',
                500
            );
        }
    }
    
    public function resendVerificationEmail(Request $request)
    {
        try {
            $user = $request->user();

            if ($user->hasVerifiedEmail()) {
                return ResponseFormatter::error(null, 'Email already verified.', 400);
            }

            $user->sendEmailVerificationNotification();

            return ResponseFormatter::success(null, 'Verification email resent successfully.');
        } catch (\Exception $e) {
            return ResponseFormatter::error(
                ['error' => $e->getMessage()],
                'Failed to resend verification email.',
                500
            );
        }
    }

}
