<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ParentProfileController extends Controller
{
    // Display BPPOKU Profile
    public function index()
    {
        $user = Auth::user();

        $savedData = DB::table('parent_profiles')
            ->where('user_id', $user->user_id)
            ->value('profile_data');

        $data = $savedData
            ? json_decode($savedData, true)
            : [];

        if (!is_array($data)) {
            $data = [];
        }

        return view('parent.profile', [
            'userName' => $user->full_name ?? 'Parent',
            'data' => $data,
        ]);
    }

    // Save BPPOKU Profile
    public function store(Request $request)
    {
        $user = Auth::user();

        $arrayFields = [
            'marital_status',
            'education_level',
            'employment_type',
            'employment_status',
            'citizenship',
        ];

        $textFields = [
            'number_of_children',
            'home_phone',
            'office_phone',
            'mobile_phone',
            'email',
            'correspondence_address',
            'city',
            'postal_code',
            'state',
            'other_education',
            'field_of_study',
            'institution',
            'work',
            'employer_name',
            'employer_phone',
            'employer_address',
            'employer_city',
            'employer_postal_code',
            'employer_state',
            'income',
            'other_income',
            'job_search',
            'kin_mykad',
            'kin_passport',
            'kin_full_name',
            'other_citizenship',
            'kin_relationship',
            'kin_employment',
            'kin_income',
            'kin_permanent_address',
            'kin_postal_code',
            'kin_city',
            'kin_state',
            'kin_home_phone',
            'kin_office_phone',
            'kin_mobile_phone',
            'kin_email',
            'kin_correspondence_address',
        ];

        $profileData = [];

        foreach ($arrayFields as $field) {
            $value = $request->input($field, []);

            $profileData[$field] = is_array($value)
                ? $value
                : [];
        }

        foreach ($textFields as $field) {
            $profileData[$field] = trim(
                (string) $request->input($field, '')
            );
        }

        $jsonData = json_encode(
            $profileData,
            JSON_UNESCAPED_UNICODE
        );

        DB::table('parent_profiles')->updateOrInsert(
            ['user_id' => $user->user_id],
            ['profile_data' => $jsonData]
        );

        return redirect()
            ->route('parent.profile')
            ->with('success', 'BPPOKU Profile saved successfully!');
    }
}
