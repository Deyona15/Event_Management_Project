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
    Schema::create('event_assignments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('booking_id')->constrained()->onDelete('cascade');
        $table->string('requirement_type'); // e.g., 'DJ', 'Catering', 'Decor'
        $table->string('assigned_vendor')->nullable();
        $table->enum('status', ['Pending', 'In Progress', 'Completed'])->default('Pending');
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('assigned_manager_id');
        });
    }
};