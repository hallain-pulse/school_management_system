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
        Schema::create('subjects_detailings', function (Blueprint $table) {
            $table->id();
           

            // Foreign key for Class
            $table->foreignId('class_id')
                  ->constrained('classes_detailings')
                  ->onDelete('cascade');

            // Foreign key for Teacher (qualification based)
            $table->foreignId('teacher_id')
                  ->constrained('teacher_qualifications')
                  ->onDelete('cascade');

                  $table->string('subject_name');              // subject name
            // Department & Category
            $table->string('department')->nullable();
            $table->string('category')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_subjects');
    }
};
