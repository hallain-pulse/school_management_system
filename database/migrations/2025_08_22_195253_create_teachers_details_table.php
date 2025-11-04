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
        Schema::create('teachers_details', function (Blueprint $table) {
                $table->id();
                // 🔹 Personal details
                $table->string('profile_image')->nullable();
                $table->string('first_name');
                $table->string('last_name');
                $table->date('dob')->nullable();
                $table->string('cnic')->nullable();
                $table->string('email')->unique();
                $table->enum('gender', ['Male', 'Female', 'Other']);
                $table->date('available_from')->nullable();
    
                // 🔹 Skills & subjects (comma separated)
                $table->text('skills')->nullable(); 
                $table->text('subjects_you_can_teach')->nullable();
    
                // 🔹 Academic details (comma separated)
                $table->text('degrees')->nullable();
                $table->text('academic_from_dates')->nullable();
                $table->text('academic_to_dates')->nullable();
                $table->text('major_subjects')->nullable();
                $table->text('institutions')->nullable();
                $table->text('grades')->nullable();
    
                // 🔹 Experience details (comma separated)
                $table->text('organizations')->nullable();
                $table->text('titles')->nullable();
                $table->text('experience_from_dates')->nullable();
                $table->text('experience_to_dates')->nullable();
                $table->text('certificates');
                $table->enum('status', ['under_review', 'accepted', 'rejected'])->nullable();
                $table->string('reasonOfRejection',250)->nullable();
                $table->string('classSection',50)->nullable();
    
                $table->timestamps();
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teachers_details', function (Blueprint $table) {
            //
        });
    }
};
