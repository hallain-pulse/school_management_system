<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('experience_details', function (Blueprint $table) {
            // change titles to string
            $table->string('titles')->nullable()->change();

            // change experience_to_dates to date
            $table->date('experience_to_dates')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('experience_details', function (Blueprint $table) {
            // rollback to original definitions
            $table->date('titles')->nullable()->change();
            $table->string('experience_to_dates')->nullable()->change();
        });
    }
};
