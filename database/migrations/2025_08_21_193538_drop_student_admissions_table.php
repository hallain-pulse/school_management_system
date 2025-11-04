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
    Schema::dropIfExists('student_admissions');
}

public function down(): void
{
    Schema::create('student_admissions', function (Blueprint $table) {
        $table->id();
        // add columns back if you want rollback
        $table->timestamps();
    });
}
};
