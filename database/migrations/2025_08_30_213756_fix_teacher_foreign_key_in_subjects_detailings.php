<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subjects_detailings', function (Blueprint $table) {
            // Drop wrong foreign key
            $table->dropForeign(['teacher_id']);

            // Add correct foreign key pointing to teachers_details table
            $table->foreign('teacher_id')
                  ->references('id')
                  ->on('teachers_details')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('subjects_detailings', function (Blueprint $table) {
            // Drop correct foreign key
            $table->dropForeign(['teacher_id']);

            // Re-add previous (wrong) foreign key if needed
            $table->foreign('teacher_id')
                  ->references('id')
                  ->on('teacher_qualifications')
                  ->onDelete('cascade');
        });
    }
};
