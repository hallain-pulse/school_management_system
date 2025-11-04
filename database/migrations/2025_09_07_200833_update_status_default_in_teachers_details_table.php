<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // First, update existing NULL values to 'under_review'
        \App\Models\TeacherDetail::whereNull('status')->update(['status' => 'under_review']);

        // Then modify the column to set default and NOT NULL
        Schema::table('teachers_details', function (Blueprint $table) {
            $table->enum('status', ['under_review', 'accepted', 'rejected'])
                  ->default('under_review')
                  ->change();
        });
    }

    public function down(): void
    {
        Schema::table('teachers_details', function (Blueprint $table) {
            $table->enum('status', ['under_review', 'accepted', 'rejected'])
                  ->nullable()
                  ->default(null)
                  ->change();
        });
    }
};
