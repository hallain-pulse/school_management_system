<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_admission_details', function (Blueprint $table) {
            $table->id();

            // 🔹 Student Info
            $table->string('student_firstName');
            $table->string('student_lastName');
            $table->string('student_email')->nullable();
            $table->date('student_dob');
            $table->string('student_gender');
            $table->string('student_class');
            $table->text('student_postal_address');
            $table->string('student_postal_code')->nullable();
            $table->string('student_district')->nullable();
            $table->string('student_province');

            // 🔹 File Uploads
            $table->string('profile_image');
            $table->string('certificate');

            // 🔹 Parent / Guardian Info
            $table->string('parent_first_name')->nullable();
            $table->string('parent_last_name')->nullable();
            $table->string('cnic')->nullable();
            $table->boolean('parents_alive')->nullable(); // 1 = Yes, 0 = No
            $table->string('relationship')->nullable();

            // Guardian Fields
            $table->string('guardian_first_name')->nullable();
            $table->string('guardian_last_name')->nullable();
            $table->string('guardian_relation_detail')->nullable();
            $table->string('guardian_cnic')->nullable();

            // Contact Info
            $table->string('parent_contact')->nullable();
            $table->string('parent_email')->nullable();

            // Terms & Conditions
            $table->boolean('terms')->default(0); // checked = 0 , unchecked =1

            $table->enum('status', ['under_review', 'accepted', 'rejected'])->nullable();
            $table->string('reasonOfRejection',250)->nullable();
            $table->string('classSection',50)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_admission_details');
    }
};

