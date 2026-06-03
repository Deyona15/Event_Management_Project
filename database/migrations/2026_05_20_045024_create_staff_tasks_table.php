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
        Schema::create('staff_tasks', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('event_id'); // Link to the event [cite: 3]
    $table->unsignedBigInteger('staff_id'); // The staff member added by Admin
    $table->string('task_description');    // e.g., "Setup Stage"
    $table->enum('priority', ['Low', 'Medium', 'High'])->default('Medium');
    $table->enum('status', ['Pending', 'In Progress', 'Completed'])->default('Pending');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_tasks');
    }
};
