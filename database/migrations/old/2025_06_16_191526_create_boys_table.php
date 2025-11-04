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
        Schema::create('boys', function (Blueprint $table) {
            $table->id();
            $table->string('name',30);
            $table->string('email',50)->nullable()->unique();
            $table->string('age');
            $table->string('city');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('boys', function (Blueprint $table) {
            //
        });
    }
};
