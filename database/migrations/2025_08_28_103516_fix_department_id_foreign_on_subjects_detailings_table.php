<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Set invalid department_id values to NULL
        DB::table('subjects_detailings')
            ->whereNotIn('department_id', function ($query) {
                $query->select('id')->from('departments');
            })
            ->update(['department_id' => null]);

        // Step 2: Make department_id nullable
        Schema::table('subjects_detailings', function (Blueprint $table) {
            $table->unsignedBigInteger('department_id')->nullable()->change();
        });

        // Step 3: Add foreign key
        Schema::table('subjects_detailings', function (Blueprint $table) {
            $table->foreign('department_id')
                  ->references('id')
                  ->on('departments')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('subjects_detailings', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->unsignedBigInteger('department_id')->nullable(false)->change();
        });
    }
};
