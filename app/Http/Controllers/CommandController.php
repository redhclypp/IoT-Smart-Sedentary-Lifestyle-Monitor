<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommandController extends Controller
{
    public function get(Request $request)
    {
        $device_id = $request->device_id;

        $command = DB::table('commands')
            ->where('device_id', $device_id)
            ->where('executed', 0)
            ->orderBy('created_at','asc')
            ->first();

        if (!$command) {
            return response()->json([
                'command' => null
            ]);
        }

        DB::table('commands')
            ->where('id', $command->id)
            ->update([
                'executed' => 1,
                'updated_at' => now()
            ]);

        return response()->json([
            'command' => $command->command
        ]);
    }

    public function send(Request $request)
    {
        DB::table('commands')->insert([
            'device_id' => $request->device_id,
            'command'   => $request->command,
            'executed'  => 0,
            'created_at'=> now(),
            'updated_at'=> now()
        ]);

        return response()->json([
            'status' => 'sent'
        ]);
    }
}