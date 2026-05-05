<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sensor_data', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('device_id');              
    $table->timestamp('timestamp')->default(now());
    $table->enum('activity', ['duduk', 'berjalan', 'berbaring'])->default('duduk');
    $table->integer('sitting_duration')->default(0);
    $table->json('sensor_raw')->nullable();
    
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sensor_data');
    }
};
