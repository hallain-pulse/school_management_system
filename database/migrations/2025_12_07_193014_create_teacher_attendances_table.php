<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('teacher_attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('teacher_id');
            $table->date('attendance_date');
            $table->string('status');
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->timestamps();

            $table->foreign('teacher_id')
                ->references('id')
                ->on('teachers_details')
                ->onDelete('cascade');

            $table->unique(['teacher_id', 'attendance_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('teacher_attendances');
    }
};

