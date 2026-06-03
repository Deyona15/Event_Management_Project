<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() {
    Schema::table('contact_messages', function (Blueprint $table) {
        // Adds a category (Inquiry, Complaint, Question)
        $table->string('type')->default('Inquiry'); 
        // Adds a status (Pending, Resolved, Converted)
        $table->string('status')->default('Pending'); 
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            //
        });
    }
};
