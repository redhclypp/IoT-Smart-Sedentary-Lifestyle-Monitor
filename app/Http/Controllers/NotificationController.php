<?php

namespace App\Http\Controllers;

use App\Models\NotificationSetting;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        if (!$userId) {
            return redirect()->route('login');
        }

        $settings = NotificationSetting::firstOrCreate(
            ['user_id' => $userId],
            ['threshold' => 120, 'web_notif' => true, 'whatsapp_notif' => false, 'buzzer_notif' => true]
        );

        return view('notifications.index', compact('settings'));
    }

    public function save(Request $request)
    {
    $userId = auth()->id();

    if (!$userId) {
        return response()->json(['status' => 'error', 'message' => 'Unauthenticated'], 401);
    }

    $request->validate([
        'threshold'       => ['required', 'integer', 'min:1', 'max:1440'],
        'web_notif'       => ['nullable', 'boolean'],
        'whatsapp_notif'  => ['nullable', 'boolean'],
        'buzzer_notif'    => ['nullable', 'boolean'],
        'phone'           => ['required_if:whatsapp_notif,true', 'string', 'max:20'],
    ]);

    NotificationSetting::updateOrCreate(
        ['user_id' => $userId],
        [
            'threshold'      => $request->threshold,
            'web_notif'      => $request->boolean('web_notif'),
            'whatsapp_notif' => $request->boolean('whatsapp_notif'),
            'buzzer_notif'   => $request->boolean('buzzer_notif'),
            'phone'          => $request->phone,
        ]
    );

    return response()->json(['status' => 'ok', 'message' => 'Settings saved!']);
    }
}