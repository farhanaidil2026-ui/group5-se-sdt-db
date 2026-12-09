<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Throwable;

class ChildProfileController extends Controller
{
    // Display Child Profile Page
    public function create()
    {
        return view('parent.childprofile', [
            'child_name' => '',
            'birthday' => '',
            'mykad' => '',
            'favourite_item' => '',
            'communication_level' => '',
            'age' => '',
        ]);
    }

    // Save Child Profile
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'child_name' => ['required', 'string', 'max:255'],
            'birthday' => ['required', 'date', 'before_or_equal:today'],
            'mykad' => ['nullable', 'string', 'max:20'],
            'favourite_item' => [
                'required',
                'in:Apple,Puzzle,Pets,Cars',
            ],
            'communication_level' => [
                'required',
                'in:Non-verbal,Single Words,Short Phrases',
            ],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ], [
            'child_name.required' => 'Please fill in all required fields.',
            'birthday.required' => 'Please fill in all required fields.',
            'birthday.before_or_equal' => 'Please enter a valid date of birth.',
            'favourite_item.required' => 'Please fill in all required fields.',
            'communication_level.required' => 'Please fill in all required fields.',
            'photo.image' => 'Only JPG, PNG and WEBP images are allowed.',
            'photo.mimes' => 'Only JPG, PNG and WEBP images are allowed.',
            'photo.max' => 'Photo must not exceed 5MB.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();
        $photoPath = null;

        // Handle photo upload
        if ($request->hasFile('photo')) {

            $photo = $request->file('photo');

            $extension = $photo->extension();

            $filename = Str::random(32) . '.' . $extension;

            $photo->move(
                public_path('assets/uploads'),
                $filename
            );

            $photoPath = 'assets/uploads/' . $filename;
        }

        try {

            DB::transaction(function () use (
                $request,
                $user,
                $photoPath
            ) {

                // Insert Child Profile
                DB::table('children')->insert([
                    'user_id' => $user->user_id,
                    'child_name' => $request->child_name,
                    'date_of_birth' => $request->birthday,
                    'mykad' => $request->mykad ?: null,
                    'photo' => $photoPath,
                    'favourite_item' => $request->favourite_item,
                    'communication_level' => $request->communication_level,
                ]);

                // Mark initial setup as completed
                DB::table('users')
                    ->where('user_id', $user->user_id)
                    ->update([
                        'profile_setup_completed' => 1,
                    ]);
            });

            return redirect('/parent/dashboard');

        } catch (Throwable $e) {

            return back()
                ->withErrors([
                    'general' => 'Unable to save child profile. Please try again.',
                ])
                ->withInput();
        }
    }
}
