<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subjects_detailings', function (Blueprint $table) {
            // Make department_id nullable
            $table->unsignedBigInteger('department_id')->nullable()->change();

            // Add foreign key to departments.id
            $table->foreign('department_id')
                  ->references('id')
                  ->on('departments')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('subjects_detailings', function (Blueprint $table) {
            // Drop foreign key
            $table->dropForeign(['department_id']);

            // Make department_id NOT NULL again
            $table->unsignedBigInteger('department_id')->nullable(false)->change();
        });
    }
};
