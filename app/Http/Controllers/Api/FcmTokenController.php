<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FcmTokenController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fcm_token' => ['required', 'string', 'max:1000'],
        ]);

        $request->user()->forceFill([
            'fcm_token' => $validated['fcm_token'],
        ])->save();

        return response()->json([
            'message' => 'FCM token berhasil disimpan.',
            'fcm_token' => $validated['fcm_token'],
        ]);
    }
}