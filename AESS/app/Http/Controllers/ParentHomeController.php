<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ParentHomeController extends Controller
{
    public function index()
    {
        // Get logged-in parent
        $user = Auth::user();

        // Check profile setup status
        $profileStatus = DB::table('users')
            ->where('user_id', $user->user_id)
            ->value('profile_setup_completed');

        // Decide Parent Mode destination
        $parentModeLink = ($profileStatus == 1)
            ? '/parent/dashboard'
            : '/parent/child-profile';

        // Get latest child profile
        $child = DB::table('children')
            ->where('user_id', $user->user_id)
            ->orderByDesc('child_id')
            ->first(['child_id', 'child_name', 'photo']);

        return view('parent.home', [
            'userName' => $user->full_name ?? 'Parent',
            'parentModeLink' => $parentModeLink,
            'child' => $child,
        ]);
    }
}
