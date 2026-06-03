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
        Schema::create('payment_requests', function (Blueprint $table) {

    $table->id();

    $table->foreignId('booking_id')->constrained()->onDelete('cascade');

    $table->foreignId('client_id')->constrained('users')->onDelete('cascade');

    $table->decimal('amount', 10, 2);

    $table->string('payment_method');

    $table->string('utr_number');

    $table->string('status')->default('Pending');

    $table->foreignId('verified_by_manager')
          ->nullable()
          ->constrained('users')
          ->nullOnDelete();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_requests');
    }
};
