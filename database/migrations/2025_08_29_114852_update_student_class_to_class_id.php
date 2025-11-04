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
    Schema::table('student_admission_details', function (Blueprint $table) {
        // remove old column
        $table->dropColumn('student_class');

        // add new foreign key
        $table->unsignedBigInteger('class_id')->after('student_gender');
        $table->foreign('class_id')
              ->references('id')
              ->on('classes_detailings')
              ->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::table('student_admission_details', function (Blueprint $table) {
        $table->dropForeign(['class_id']);
        $table->dropColumn('class_id');
        $table->string('student_class');
    });
}

};
