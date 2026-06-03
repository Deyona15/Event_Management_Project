<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_attendance', function (Blueprint $table) {

            $table->id();

            $table->foreignId('booking_id');

            $table->foreignId('staff_id');

            $table->string('latitude')->nullable();

            $table->string('longitude')->nullable();

            $table->timestamp('check_in_time')->nullable();

            $table->string('status')->default('Absent');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_attendance');
    }
};