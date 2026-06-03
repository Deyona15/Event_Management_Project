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
    Schema::create('offers', function (Blueprint $table) {
        $table->id();
        $table->foreignId('venue_id')->constrained('venues')->onDelete('cascade');
        $table->string('offer_name');
        $table->enum('discount_type', ['percentage', 'flat'])->default('percentage');
        $table->decimal('discount_value', 10, 2)->default(0.00);
        $table->date('start_date');
        $table->date('end_date'); 
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
