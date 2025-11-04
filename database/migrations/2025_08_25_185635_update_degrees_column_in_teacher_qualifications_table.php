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
        Schema::table('teacher_qualifications', function (Blueprint $table) {
            if (Schema::hasColumn('teacher_qualifications', 'degrees')) {
                $table->dropColumn('degrees');
            }
    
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
        Schema::table('teacher_qualificatons', function (Blueprint $table) {
            //
        });
    }
};
