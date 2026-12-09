<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SignUpController extends Controller
{
    // Display Sign Up Page
    public function showSignup()
    {
        if (Auth::check()) {
            return redirect('/parent/dashboard');
        }

        return view('auth.signup');
    }

    // Process Registration
    public function signup(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
            'confirm_password' => ['required', 'same:password'],
            'privacy' => ['accepted'],
        ], [
            'full_name.required' => 'Please complete all fields.',
            'email.required' => 'Please complete all fields.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Please complete all fields.',
            'password.min' => 'Password must contain at least 8 characters.',
            'confirm_password.required' => 'Please complete all fields.',
            'confirm_password.same' => 'Passwords do not match.',
            'privacy.accepted' => 'Please agree to the BPPOKU data privacy guidelines.',
        ]);

        // Check whether email already exists
        $emailExists = DB::table('users')
            ->where('email', $validated['email'])
            ->exists();

        if ($emailExists) {
            return back()
                ->withErrors([
                    'email' => 'This email is already registered.',
                ])
                ->withInput($request->only('full_name', 'email'));
        }

        // Create new parent account
        DB::table('users')->insert([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'password_hash' => Hash::make($validated['password']),
        ]);

        return redirect('/login?registered=1');
    }
}
