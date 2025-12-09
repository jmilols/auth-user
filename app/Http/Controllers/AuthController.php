<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\VerifyEmail;
use App\Mail\ResetPassword;

class AuthController extends Controller
{
    // Handle user registration
    public function signup(Request $request)
    {
        // Validate incoming data
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Delete any expired unverified accounts with this email
        User::where('email', $data['email'])
            ->whereNull('email_verified_at')
            ->whereNotNull('verification_token')
            ->where('verification_token_expires', '<', now())
            ->delete();

        // Check if email is already taken by a verified account
        if (User::where('email', $data['email'])->exists()) {
            return response()->json(['message' => 'Email already taken'], 422);
        }

        // Generate verification token
        $token = Str::random(60);

        // Create new user with hashed password
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'verification_token' => $token,
            'verification_token_expires' => now()->addMinutes(1),
        ]);

        // Send verification email
        Mail::to($user->email)->send(new VerifyEmail($token));

        return response()->json([
            'message' => 'Signup successful! Check your email to verify.',
            'user' => $user
        ], 201);
    }

    // Handle user login
    public function login(Request $request)
    {
        // Validate login credentials
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt to authenticate user
        if (Auth::attempt($data)) {
            $user = Auth::user();
            
            // Check if email is verified
            if (!$user->hasVerifiedEmail()) {
                Auth::logout();
                return response()->json([
                    'message' => 'Please verify your email before logging in. Check your inbox for the verification link.'
                ], 403);
            }
            
            // Regenerate session for security
            $request->session()->regenerate();
            return response()->json([
                'message' => 'Login successful',
                'user' => $user
            ]);
        }

        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    // Handle user logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Logged out']);
    }

    // Verify user's email with token
    public function verifyEmail($token)
    {
        // Find user by verification token
        $user = User::where('verification_token', $token)->first();

        if (!$user) {
            return response()->json(['message' => 'Invalid verification link'], 404);
        }

        // Check if token is expired
        if ($user->verification_token_expires < now()) {
            $user->delete();
            return response()->json(['message' => 'Verification link expired. Your account has been deleted. Please sign up again.'], 410);
        }

        // Mark email as verified
        $user->email_verified_at = now();
        $user->verification_token = null;
        $user->verification_token_expires = null;
        $user->save();

        return response()->json(['message' => 'Email verified successfully']);
    }

    // Send password reset link
    public function forgotPassword(Request $request)
    {
        // Validate email
        $data = $request->validate([
            'email' => 'required|email',
        ]);

        // Find user by email
        $user = User::where('email', $data['email'])->first();

        if (!$user) {
            return response()->json(['message' => 'Email not found'], 404);
        }

        // Generate reset token
        $token = Str::random(60);
        $user->reset_token = $token;
        $user->reset_token_expires = now()->addHour();
        $user->save();

        // Send reset email
        Mail::to($user->email)->send(new ResetPassword($token));

        return response()->json(['message' => 'Password reset link sent']);
    }

    // Reset user's password with token
    public function resetPassword(Request $request)
    {
        // Validate token and new password
        $data = $request->validate([
            'token' => 'required',
            'password' => 'required|min:6',
        ]);

        // Find user by reset token
        $user = User::where('reset_token', $data['token'])->first();

        // Check if token is valid and not expired
        if (!$user || $user->reset_token_expires < now()) {
            return response()->json(['message' => 'Invalid or expired token'], 400);
        }

        // Update password and clear reset token
        $user->password = Hash::make($data['password']);
        $user->reset_token = null;
        $user->reset_token_expires = null;
        $user->save();

        return response()->json(['message' => 'Password reset successful']);
    }

    // Get currently authenticated user
    public function getUser(Request $request)
    {
        return response()->json(['user' => Auth::user()]);
    }
}

