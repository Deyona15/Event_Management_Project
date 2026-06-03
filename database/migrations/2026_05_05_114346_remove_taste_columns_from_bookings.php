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
        $table->dropColumn([
            'dj_taste',
            'catering_taste',
            'decor_taste'
        ]);
    });
}

public function down()
{
    Schema::table('bookings', function (Blueprint $table) {
        $table->string('dj_taste')->nullable();
        $table->string('catering_taste')->nullable();
        $table->string('decor_taste')->nullable();
    });
}
};
