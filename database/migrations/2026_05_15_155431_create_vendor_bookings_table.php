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
        Schema::create('vendor_bookings', function (Blueprint $table) {

            $table->id();

            // Vendor Relationship
            $table->foreignId('vendor_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Booking Relationship
            $table->foreignId('booking_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Event Details
            $table->date('event_date');

            // Afternoon / Evening Slot
            $table->string('time_slot');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_bookings');
    }
};