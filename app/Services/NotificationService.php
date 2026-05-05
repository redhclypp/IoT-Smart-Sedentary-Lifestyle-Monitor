<?php

namespace App\Services;

use App\Models\NotificationSetting;
use App\Models\Device;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public function sendWhatsapp(int $userId, string $message): bool
    {
    $settings = NotificationSetting::where('user_id', $userId)->first();

    if (!$settings || !$settings->whatsapp_notif || empty($settings->phone)) {
        return false;
    }

    try {
        // Bersihkan nomor HP
        $phone = preg_replace('/[^0-9]/', '', $settings->phone);
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        } elseif (substr($phone, 0, 2) !== '62') {
            $phone = '62' . $phone;
        }

        $response = Http::asForm()->post('https://api.fonnte.com/send', [
            'target'   => $phone,
            'message'  => $message,
            'token'    => env('FONNTE_TOKEN'),
        ]);

        Log::info('Fonnte WA Response: ' . $response->body());

        return $response->successful() && str_contains(strtolower($response->body()), 'success');

    } catch (\Exception $e) {
        Log::error('Fonnte WhatsApp Error: ' . $e->getMessage());
        return false;
    }
    }

    public function checkAndNotify(int $userId, int $sittingDuration): void
    {
        $settings = NotificationSetting::where('user_id', $userId)->first();

        if (!$settings) return;

        if ($sittingDuration >= $settings->threshold &&
        $sittingDuration % $settings->threshold == 0 &&
        $settings->last_notified_duration != $sittingDuration) {

            // Kirim WA kalau aktif
            if ($settings->whatsapp_notif) {
                $message = "⚠️ Sedentary Alert!\n\n"
                    . "Kamu sudah duduk selama {$sittingDuration} menit.\n"
                    . "Threshold kamu: {$settings->threshold} menit.\n\n"
                    . "Yuk gerak sebentar!";

                $this->sendWhatsapp($userId, $message);
                $settings->update([
                    'last_notified_duration' => $sittingDuration
                ]);
            }

            // Insert command buzzer kalau aktif
            if ($settings->buzzer_notif) {
                $device = Device::where('user_id', $userId)->first();
                if ($device) {
                    DB::table('commands')->insert([
                        'device_id'  => $device->id,
                        'command'    => 'BUZZ',
                        'executed'   => false,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

        }
    }
}