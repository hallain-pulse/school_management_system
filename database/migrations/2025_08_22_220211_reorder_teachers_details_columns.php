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
        Schema::table('teachers_details', function (Blueprint $table) {
            // Move subjects_you_can_teach before available_from
            $table->text('subjects_you_can_teach')->nullable()->after('gender')->change();

            // Move skills after subjects_you_can_teach
            $table->text('skills')->nullable()->after('subjects_you_can_teach')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teachers_details', function (Blueprint $table) {
            //
        });
    }
};
