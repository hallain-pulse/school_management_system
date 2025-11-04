<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Fix department_id - set invalid values to NULL
        DB::table('subjects_detailings')
            ->whereNotIn('department_id', function ($query) {
                $query->select('id')->from('departments');
            })
            ->update(['department_id' => null]);

        Schema::table('subjects_detailings', function (Blueprint $table) {
            // Drop old foreign keys if they exist
            $table->dropForeign(['teacher_id']);
            $table->dropForeign(['department_id']);

            // Make department_id nullable
            $table->unsignedBigInteger('department_id')->nullable()->change();

            // Add foreign key for teacher_id
            $table->foreign('teacher_id')
                  ->references('id')
                  ->on('teachers_details')
                  ->onDelete('cascade');

            // Add foreign key for department_id
            $table->foreign('department_id')
                  ->references('id')
                  ->on('departments')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('subjects_detailings', function (Blueprint $table) {
            // Drop both foreign keys
            $table->dropForeign(['teacher_id']);
            $table->dropForeign(['department_id']);

            // Make department_id NOT NULL again
            $table->unsignedBigInteger('department_id')->nullable(false)->change();

            // Optionally, restore teacher_id foreign key to old table if needed
            $table->foreign('teacher_id')
                  ->references('id')
                  ->on('teacher_qualifications')
                  ->onDelete('cascade');
        });
    }
};
