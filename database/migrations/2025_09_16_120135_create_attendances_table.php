<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();

            // Foreign keys with cascade delete
            $table->foreignId('student_id')
                  ->constrained('student_admission_details')
                  ->onDelete('cascade');

            $table->foreignId('class_id')
                  ->constrained('classes_detailings')
                  ->onDelete('cascade');

            $table->date('date');
            $table->enum('status', ['present', 'absent', 'late']);
            $table->integer('fine_amount')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
