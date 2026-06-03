<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('bookings', function (Blueprint $table) {
        $table->string('catering_type')->nullable();
        $table->string('decoration_style')->nullable();
        $table->string('music_type')->nullable();
        $table->text('planning_notes')->nullable();
          $table->string('event_time_slot')->nullable();
        $table->integer('guest_count')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            //
        });
    }
};
