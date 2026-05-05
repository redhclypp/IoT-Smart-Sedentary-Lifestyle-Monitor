<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class api_clients extends Model
{
    public $timestamps = false;
    protected $fillable = ['name', 'api_key', 'user_id', 'is_used'];
}