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
    Schema::create('tasks', function (Blueprint $table) {
        $table->id();
        $table->string('task_name'); // e.g., "Check decoration setup"
        $table->unsignedBigInteger('assigned_to'); // The Staff User ID
        $table->unsignedBigInteger('event_id'); // Link to the event
        $table->string('status')->default('Pending'); // Pending or Completed
        $table->timestamps();

        // Foreign Key Constraints
        $table->foreign('assigned_to')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};


