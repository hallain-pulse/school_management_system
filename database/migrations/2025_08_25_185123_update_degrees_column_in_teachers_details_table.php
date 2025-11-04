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
            // Drop old column if it exists
            if (Schema::hasColumn('teachers_details')){
                $table->dropColumn('degrees');
            }

            // Add new degree_id column
            $table->foreignId('degree_id')
                  ->nullable()
                  ->constrained('degrees')
                  ->onDelete('set null');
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
