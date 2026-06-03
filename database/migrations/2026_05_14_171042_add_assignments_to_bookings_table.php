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
        // Adding columns to store the names of the assigned vendors
        $table->string('dj_assigned')->nullable();
        $table->string('caterer_assigned')->nullable();
        $table->string('decor_assigned')->nullable(); // Good to add this too!
    });
}

public function down()
{
    Schema::table('bookings', function (Blueprint $table) {
        $table->dropColumn(['dj_assigned', 'caterer_assigned', 'decor_assigned']);
    });
}
};
