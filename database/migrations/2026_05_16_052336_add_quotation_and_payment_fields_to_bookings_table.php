<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            // VENDOR STATUS
            $table->string('dj_status')->default('Pending');
            $table->string('caterer_status')->default('Pending');
            $table->string('decorator_status')->default('Pending');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            $table->dropColumn([
                
                'dj_status',
                'caterer_status',
                'decorator_status'
            ]);
        });
    }
};