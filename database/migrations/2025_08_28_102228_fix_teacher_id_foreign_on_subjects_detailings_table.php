<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subjects_detailings', function (Blueprint $table) {
            // Drop the old foreign key
            $table->dropForeign(['teacher_id']);

            // Add the correct foreign key
            $table->foreign('teacher_id')
                  ->references('id')
                  ->on('teachers_details') // correct table
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('subjects_detailings', function (Blueprint $table) {
            // Drop the correct foreign key
            $table->dropForeign(['teacher_id']);

            // Revert to previous foreign key if needed
            $table->foreign('teacher_id')
                  ->references('id')
                  ->on('teacher_qualifications') // old table
                  ->onDelete('cascade');
        });
    }
};
