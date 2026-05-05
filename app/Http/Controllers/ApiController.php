<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Device;
use App\Services\NotificationService;

class ApiController extends Controller
{
    public function ingest(Request $request)
    {
        // 1. Cari api_client berdasarkan api_key yang dikirim ESP32
        $apiClient = \App\Models\api_clients::where('api_key', $request->api_key)
            ->where('is_used', true)
            ->first();

        if (!$apiClient) {
            return response()->json([
                'status'  => 'error',
                'message' => 'API key tidak valid'
            ], 401);
        }

        // 2. Ambil user dari api_client
        $user = \App\Models\User::find($apiClient->user_id);

        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        // 3. Cari atau buat device milik user
        $device = \App\Models\Device::firstOrCreate(
            ['user_id' => $user->id],
            ['device_name' => 'Smart Chair ' . $user->name]
        );

        // 4. Simpan data sensor
        DB::table('sensor_data')->insert([
            'device_id'        => $device->id,
            'activity'         => $request->activity,
            'sitting_duration' => $request->sitting_duration,
            'timestamp'        => now()
        ]);

        // 5. Cek threshold & kirim notif WA kalau perlu
        $notifService = new \App\Services\NotificationService();
        $notifService->checkAndNotify($user->id, (int) $request->sitting_duration);

        return response()->json(['status' => 'ok']);
    }

    public function dashboard(Request $request)
{
    $user = auth()->user();

    if (!$user) {
        return response()->json(['status' => 'error', 'message' => 'Unauthenticated'], 401);
    }

    $deviceIds = Device::where('user_id', $user->id)->pluck('id');

    $query = DB::table('sensor_data')
        ->whereIn('device_id', $deviceIds);

    if ($request->range === 'day') {
        $query->whereDate('timestamp', now());
    } elseif ($request->range === 'week') {
        $query->whereRaw('WEEK(timestamp) = WEEK(NOW())');
    } elseif ($request->range === 'month') {
        $query->whereRaw('MONTH(timestamp) = MONTH(NOW())');
    }

    if ($request->date) {
        $query->whereDate('timestamp', $request->date);
    }

    return response()->json(
        $query->orderBy('timestamp', 'desc')->get()
    );
}

    public function getCommand(Request $request)
    {
        $apiClient = \App\Models\api_clients::where('api_key', $request->api_key)
            ->where('is_used', true)->first();

        if (!$apiClient) {
            return response()->json(['command' => null], 401);
        }

        $device = \App\Models\Device::where('user_id', $apiClient->user_id)->first();

        if (!$device) {
            return response()->json(['command' => null]);
        }

        $command = DB::table('commands')
            ->where('device_id', $device->id)
            ->where('executed', false)
            ->orderBy('created_at', 'asc')
            ->first();

        return response()->json([
            'command'    => $command ? $command->command : null,
            'command_id' => $command ? $command->id : null,
        ]);
    }

    public function markCommandDone(Request $request)
    {
        DB::table('commands')
            ->where('id', $request->command_id)
            ->update(['executed' => true]);

        return response()->json(['status' => 'ok']);
    }
}