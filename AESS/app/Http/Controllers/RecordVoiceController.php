<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RecordVoiceController extends Controller
{
    // Display Record Parent Voice page
    public function index()
    {
        $userId = Auth::id();

        $recordings = DB::table('parent_voice_records')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('parent.record-voice', compact('recordings'));
    }

    // Upload and save parent voice recording
    public function upload(Request $request)
    {
        $request->validate([
            'voice_type' => [
                'required',
                'in:Non-verbal,Single Word,Short Phrases'
            ],
            'audio' => [
                'required',
                'file',
                'max:20480',
                'mimes:webm,ogg,mp4,mp3,wav'
            ],
        ]);

        $userId = Auth::id();

        $audio = $request->file('audio');

        $extension = strtolower($audio->getClientOriginalExtension());

        $fileName = Str::random(32) . '.' . $extension;

        $uploadDirectory = public_path('uploads/parent-voices');

        if (!file_exists($uploadDirectory)) {
            mkdir($uploadDirectory, 0755, true);
        }

        $audio->move($uploadDirectory, $fileName);

        $filePath = 'uploads/parent-voices/' . $fileName;

        DB::table('parent_voice_records')->insert([
            'user_id' => $userId,
            'voice_type' => $request->voice_type,
            'file_name' => $fileName,
            'file_path' => $filePath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Voice has been saved successfully.'
        ]);
    }
}
