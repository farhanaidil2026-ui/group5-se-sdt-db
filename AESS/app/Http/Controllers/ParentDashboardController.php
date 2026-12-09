<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ParentDashboardController extends Controller
{
    public function index()
    {
        // Get logged-in parent
        $user = Auth::user();

        // Get latest child profile
        $child = DB::table('children')
            ->where('user_id', $user->user_id)
            ->orderByDesc('child_id')
            ->first(['child_id', 'child_name', 'photo']);

        // Get parent profile completion
        $parentProfile = DB::table('parent_profiles')
            ->where('user_id', $user->user_id)
            ->value('profile_data');

        $hasParentProfile = !empty($parentProfile);

        // Display Parent Dashboard
        return view('parent.dashboard', [
            'userName' => $user->full_name ?? 'Parent',
            'child' => $child,
            'hasParentProfile' => $hasParentProfile,
        ]);
    }
}
