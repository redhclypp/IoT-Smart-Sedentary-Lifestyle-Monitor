<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatusController extends Controller
{
    public function update(Request $request)
    {
        DB::table('sensor_data')->insert([
            'device_id' => $request->device_id,
            'activity' => $request->activity,
            'sitting_duration' => $request->sitting_duration,
            'timestamp' => now(),
            'sensor_raw' => null
        ]);

        return response()->json([
            'status' => 'ok'
        ]);
    }
}