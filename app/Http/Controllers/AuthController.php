<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\StoreResetPasswordRequest;
use App\Jobs\ForgotPasswordJob;
use App\Models\PasswordResetToken;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::query()->where('email', '=', $request->post('email'))->first();
        if (!$user || ! Hash::check($request->post('password'), $user->getAttribute('password'))) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid Email or Password',
            ], 401);
        }

        if (!$user->getAttribute('is_allowed')) {
            return response()->json([
                'success' => false,
                'message' => 'Please wait for the admin to approve',
            ], 403);
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login Successful',
            'token' => $token,
        ]);
    }
    public function register(RegisterRequest $request): JsonResponse
    {
        if (User::query()->where('email', '=', $request->post('email'))->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Email already exists',
            ], 400);
        }

        User::query()->create([
            'name' => $request->post('name'),
            'email' => $request->post('email'),
            'password' => Hash::make($request->post('password')),
            'phone' => $request->post('phone'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Registration Successful',
        ]);
    }

    public function forgotPassword(string $email): JsonResponse
    {
        if (is_null($user = User::query()->where('email', '=', $email)->firstOrFail())) {
            return response()->json([
                'success' => false,
                'message' => 'Email not registered',
            ]);
        }

        $token = Str::random(64);
        PasswordResetToken::query()->updateOrCreate(
            ['email' => $user->email],
            [
                'token' => $token,
                'created_at' => now(),
            ]
        );
        $setupUrl = url("/reset-password/$token?email=" . urlencode($user->email));

        ForgotPasswordJob::dispatch($user, $setupUrl, $token);

        return response()->json([
            'success' => true,
            'message' => 'Forgot Password Successful',
        ]);
    }

    public function resetPassword(StoreResetPasswordRequest $request): JsonResponse
    {
        if (is_null(PasswordResetToken::query()->where('token', '=', $request->post('token'))->first())){
            return response()->json([
                'success' => false,
                'message' => 'The token is invalid or has expired',
            ]);
        }

        User::query()->where('email', '=', $request->post('email'))->update([
            'password' => Hash::make($request->post('password')),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reset Password Successful',
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout Successful',
        ]);
    }
}
