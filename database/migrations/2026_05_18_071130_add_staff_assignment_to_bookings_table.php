<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            $table->unsignedBigInteger('staff1_id')->nullable();
            $table->unsignedBigInteger('staff2_id')->nullable();

            $table->decimal('staff_cost', 10, 2)->default(10000);

        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            $table->dropColumn([
                'staff1_id',
                'staff2_id',
                'staff_cost'
            ]);

        });
    }
};