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
        Schema::table('student_admissions', function (Blueprint $table) {
            // Drop the column if it exists; no foreign key removal needed
            if (Schema::hasColumn('student_admissions', 'class_id')) {
                $table->dropColumn('class_id');
            }
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_admissions', function (Blueprint $table) {
            //
        });
    }
};
