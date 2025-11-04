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
        Schema::create('subjects_teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->reference('id')->on('teachers')->onDelete('cascade');
            $table->foreignId('subject_id')->reference('id')->on('subjects')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subjects_teachers', function (Blueprint $table) {
            //
        });
    }
};
