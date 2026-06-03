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
        // Adding the columns that are missing
        $table->string('contact')->nullable();
        $table->integer('rating')->default(0);
    });
}

public function down()
{
    Schema::table('vendors', function (Blueprint $table) {
        $table->dropColumn(['contact', 'rating']);
    });
}
};
