<?php

namespace App\Http\Controllers;

use App\Models\NotificationSetting;

class DashboardController extends Controller
{
    public function index()
    {
        $threshold = 120; // default
        $settings = NotificationSetting::where('user_id', auth()->id())->first();
        if ($settings) {
            $threshold = $settings->threshold;
        }

        return view('dashboard.index', compact('threshold'));
    }
}