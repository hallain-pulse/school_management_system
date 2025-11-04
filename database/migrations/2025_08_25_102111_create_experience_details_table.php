<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('experience_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('teachers_details')->onDelete('cascade');
            $table->string('organizations')->nullable();
            $table->date('titles')->nullable();
            $table->date('experience_from_dates')->nullable();
            $table->string('experience_to_dates')->nullable();
            $table->string('certificates');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('experience_details', function (Blueprint $table) {
            //
        });
    }
};
