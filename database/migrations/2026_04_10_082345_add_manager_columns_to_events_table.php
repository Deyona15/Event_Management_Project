<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // 1. Link to the Event Manager (Trusted Partner)
            $table->foreignId('manager_id')->after('venue_id')->nullable()->constrained('users'); 
            
            // 2. Planning stage for the Inquiry Pipeline
            $table->string('planning_stage')->default('new_inquiry')->after('status');

            // 3. Client Management: Communication Log storage
            $table->text('communication_log')->nullable()->after('planning_stage');

            // 4. Internal notes for the manager
            $table->text('internal_notes')->nullable()->after('communication_log');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign(['manager_id']);
            $table->dropColumn(['manager_id', 'planning_stage', 'communication_log', 'internal_notes']);
        });
    }
};