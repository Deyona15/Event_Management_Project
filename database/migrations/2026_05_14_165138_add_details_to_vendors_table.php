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
    Schema::table('vendors', function (Blueprint $table) {
        $table->string('category')->after('name')->nullable(); // e.g., DJ, Catering
        $table->string('specialty')->after('category')->nullable(); // e.g., Bollywood, Veg
    });
}

public function down()
{
    Schema::table('vendors', function (Blueprint $table) {
        $table->dropColumn(['category', 'specialty']);
    });
}
};
