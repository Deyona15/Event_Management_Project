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
    Schema::table('users', function (Blueprint $table) {
        $table->string('company_name')->nullable(); 
        $table->string('service_type')->nullable(); // e.g., Catering, Decoration [cite: 9]
        $table->string('specialty')->nullable(); // Out of the box: e.g., "Floral", "Drone" 
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
