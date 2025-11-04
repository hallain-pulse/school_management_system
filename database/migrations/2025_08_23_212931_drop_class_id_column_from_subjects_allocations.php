<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subjects_allocations', function (Blueprint $table) {
            // First drop foreign key
            $table->dropForeign(['class_id']);
            // Then drop the column itself
            $table->dropColumn('class_id');
        });
    }

    public function down(): void
    {
        Schema::table('subjects_allocations', function (Blueprint $table) {
            // Recreate the column and foreign key if rollback
            $table->foreignId('class_id')
                  ->constrained('classes')
                  ->onDelete('cascade');
        });
    }
};

