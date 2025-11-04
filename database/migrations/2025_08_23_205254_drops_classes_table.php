<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop foreign key constraint first
        Schema::table('subjects_allocations', function (Blueprint $table) {
            $table->dropForeign(['class_id']);
        });

        // Drop classes table
        Schema::dropIfExists('classes');
    }

    public function down(): void
    {
        // Recreate the classes table if rollback
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::table('subjects_allocations', function (Blueprint $table) {
            $table->foreign('class_id')
                  ->references('id')->on('classes')
                  ->onDelete('cascade');
        });
    }
};
