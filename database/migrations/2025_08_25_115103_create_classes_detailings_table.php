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
    Schema::create('classes_detailings', function (Blueprint $table) {
        $table->id();
        $table->string('class'); // e.g., Nursery, KG, 1st, etc.
        $table->integer('class_strength')->nullable(); // total number of students

        // Foreign key to teachers_details
        $table->foreignId('teacher_id')->nullable()
              ->constrained('teachers_details')
              ->onDelete('cascade');

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('classes_detailings', function (Blueprint $table) {
            //
        });
    }
};
