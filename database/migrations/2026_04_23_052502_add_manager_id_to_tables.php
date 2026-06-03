<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() {
    Schema::table('contact_messages', function (Blueprint $table) {
        $table->unsignedBigInteger('manager_id')->nullable(); // Who owns the lead
    });
    Schema::table('bookings', function (Blueprint $table) {
        $table->unsignedBigInteger('manager_id')->nullable(); // Who owns the event
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tables', function (Blueprint $table) {
            //
        });
    }
};
