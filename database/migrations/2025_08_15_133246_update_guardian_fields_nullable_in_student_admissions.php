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
            $table->string('guardian_first_name', 100)->nullable()->change();
            $table->string('guardian_last_name', 100)->nullable()->change();
            $table->string('guardian_relation_detail', 255)->nullable()->change();
            $table->string('guardian_cnic', 20)->nullable()->change();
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
