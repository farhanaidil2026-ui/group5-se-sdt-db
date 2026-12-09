<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{
    public function showResetPassword(Request $request)
    {
        $token = $request->query('token');

        if (!$token) {
            return redirect('/forgot-password')
                ->withErrors([
                    'email' => 'Invalid password reset link.',
                ]);
        }

        $resetRecord = DB::table('password_resets')
            ->where('token_hash', hash('sha256', $token))
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->first();

        if (!$resetRecord) {
            return redirect('/forgot-password')
                ->withErrors([
                    'email' => 'This password reset link is invalid or has expired.',
                ]);
        }

        return view('auth.reset-password', [
            'token' => $token,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8'],
            'confirm_password' => [
                'required',
                'same:password',
            ],
        ], [
            'password.required' => 'Please enter your new password.',
            'password.min' => 'Password must contain at least 8 characters.',
            'confirm_password.required' => 'Please confirm your password.',
            'confirm_password.same' => 'Passwords do not match.',
        ]);

        $resetRecord = DB::table('password_resets')
            ->where('token_hash', hash('sha256', $validated['token']))
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->first();

        if (!$resetRecord) {
            return back()->withErrors([
                'token' => 'This password reset link is invalid or has expired.',
            ]);
        }

        DB::transaction(function () use ($resetRecord, $validated) {

            DB::table('users')
                ->where('user_id', $resetRecord->user_id)
                ->update([
                    'password_hash' => Hash::make($validated['password']),
                ]);

            DB::table('password_resets')
                ->where('id', $resetRecord->id)
                ->update([
                    'used_at' => now(),
                ]);
        });

        return redirect('/login')
            ->with('success', 'Your password has been reset successfully. Please log in.');
    }
}
