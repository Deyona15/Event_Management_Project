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
        Schema::table('bookings', function (Blueprint $table) {
            $table->text('catering_requirements')->nullable();
            $table->text('decoration_requirements')->nullable();
            $table->string('decoration_image')->nullable();
        });
    } // Moved this brace down below to correctly close the up method

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Drops the columns if you ever run: php artisan migrate:rollback
            $table->dropColumn([
                'catering_requirements', 
                'decoration_requirements', 
                'decoration_image'
            ]);
        });
    }
};