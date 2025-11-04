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
        // 1. Drop the foreign key constraint temporarily
        Schema::table('subjects_allocations', function (Blueprint $table) {
            $table->dropForeign(['class_id']);
        });

        // 2. Modify the classes table (drop + recreate)
        Schema::dropIfExists('classes');

        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('class');
            $table->string('class_strength');
            $table->foreignId('teacher_id')
                  ->nullable()
                  ->constrained('teachers_details')
                  ->onDelete('set null');
            $table->timestamps();
        });

        // 3. Re-add the foreign key to subjects_allocations
        Schema::table('subjects_allocations', function (Blueprint $table) {
            $table->foreign('class_id')
                  ->references('id')
                  ->on('classes')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        // Remove the foreign key again
        Schema::table('subjects_allocations', function (Blueprint $table) {
            $table->dropForeign(['class_id']);
        });

        // Drop the modified classes table
        Schema::dropIfExists('classes');

        // Recreate the *old* classes table (without teacher_id)
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('class');
            $table->string('class_strength');
            $table->string('class_teacher'); // old column restored
            $table->timestamps();
        });

        // Re-add the foreign key back
        Schema::table('subjects_allocations', function (Blueprint $table) {
            $table->foreign('class_id')
                  ->references('id')
                  ->on('classes')
                  ->onDelete('cascade');
        });
    }
};
