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
    Schema::table('bookings', function (Blueprint $table) {

        $table->decimal(
            'advance_required',
            10,
            2
        )->nullable();

    });
}

public function down()
{
    Schema::table('bookings', function (Blueprint $table) {

        $table->dropColumn('advance_required');

    });
}
};
