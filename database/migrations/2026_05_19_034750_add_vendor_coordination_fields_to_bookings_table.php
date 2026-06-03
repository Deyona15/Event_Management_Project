<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            $table->string('staff1_status')->default('Pending');

            $table->string('staff2_status')->default('Pending');

            $table->text('event_notes')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            $table->dropColumn([
                'staff1_status',
                'staff2_status',
                'event_notes'
            ]);

        });
    }
};