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
        Schema::table('teachers_details', function (Blueprint $table) {
            // Change the 'status' column to have default 'under_review'
            $table->enum('status', ['under_review', 'accepted', 'rejected'])
                  ->default('under_review')
                  ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teachers_details', function (Blueprint $table) {
            // Revert back to nullable (if rollback needed)
            $table->enum('status', ['under_review', 'accepted', 'rejected'])
                  ->nullable()
                  ->change();
        });
    }
};
