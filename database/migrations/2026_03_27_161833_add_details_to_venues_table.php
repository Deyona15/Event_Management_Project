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
        Schema::table('venues', function (Blueprint $table) {
            table->decimal('price', 10, 2)->after('name')->nullable();
        $table->integer('capacity')->after('price')->nullable();
        $table->string('city')->after('capacity')->nullable();
        $table->string('status')->default('pending')->after('city');
        $table->string('image')->nullable()->after('status'); // Good to have for the upload!
    });
}
       
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    Schema::table('venues', function (Blueprint $table) {
        $table->dropColumn(['price', 'capacity', 'city', 'status', 'image']);
    });
}
};
