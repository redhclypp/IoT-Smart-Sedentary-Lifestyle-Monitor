<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationSetting extends Model
{
    protected $fillable = [
        'user_id', 
        'threshold', 
        'web_notif', 
        'whatsapp_notif', 
        'buzzer_notif',
        'phone'           // ← Tambahkan ini
    ];

    protected $casts = [
        'web_notif'       => 'boolean',
        'whatsapp_notif'  => 'boolean',
        'buzzer_notif'    => 'boolean',
    ];
}