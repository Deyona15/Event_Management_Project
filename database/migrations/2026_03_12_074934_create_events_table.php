<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::create('events', function (Blueprint $table) {
        $table->id();
        $table->string('event_name'); // <--- CHECK THIS NAME
        $table->string('client_name');
        $table->date('event_date');
        $table->foreignId('venue_id')->constrained('venues');
        $table->string('status')->default('Pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
