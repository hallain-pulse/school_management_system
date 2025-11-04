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
    Schema::table('student_admission_details', function (Blueprint $table) {
        $table->enum('status', ['under_review', 'accepted', 'rejected'])
              ->default('under_review')
              ->change();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_admission_details', function (Blueprint $table) {
            //
        });
    }
};
