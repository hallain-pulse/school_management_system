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
            if (Schema::hasColumn('teachers_details', 'degrees')) {
                $table->dropColumn('degrees');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teachers_details', function (Blueprint $table) {
            $table->text('degrees')->nullable(); // add it back if rollback
        });
    }
};
