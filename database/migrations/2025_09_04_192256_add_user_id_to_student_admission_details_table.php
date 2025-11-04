<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_admission_details', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->after('id');

            // Add foreign key reference to users table
            $table->foreign('user_id')
                  ->references('id')->on('users')
                  ->onDelete('cascade'); // if user deleted → student also deleted
        });
    }

    public function down(): void
    {
        Schema::table('student_admission_details', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};

