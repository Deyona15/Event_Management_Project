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
    // Adding 'Scheduled' to the allowed list
    DB::statement("ALTER TABLE bookings MODIFY COLUMN status ENUM('Pending', 'Approved', 'Scheduled', 'Cancelled', 'Completed') DEFAULT 'Pending'");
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
