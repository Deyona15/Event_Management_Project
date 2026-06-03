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
    Schema::create('catering_menus', function (Blueprint $table) {

        $table->id();

        $table->unsignedBigInteger('vendor_id');

        $table->string('category');
        // Starter, MainCourse, Dessert, Drink

        $table->string('item_name');

        $table->boolean('is_extra')->default(false);

        $table->decimal('extra_price',10,2)->default(0);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catering_menus');
    }
};