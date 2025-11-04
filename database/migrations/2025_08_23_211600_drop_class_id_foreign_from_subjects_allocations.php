<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subjects_allocations', function (Blueprint $table) {
            // Drop the foreign key constraint
            $table->dropForeign(['class_id']);
        });
    }

    public function down(): void
    {
        Schema::table('subjects_allocations', function (Blueprint $table) {
            // Recreate the foreign key in case of rollback
            $table->foreign('class_id')
                  ->references('id')
                  ->on('classes')
                  ->onDelete('cascade');
        });
    }
};
