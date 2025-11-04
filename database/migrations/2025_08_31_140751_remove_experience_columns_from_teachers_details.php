<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('teachers_details', function (Blueprint $table) {
        $table->dropColumn([
            'organizations',
            'titles',
            'experience_from_dates',
            'experience_to_dates',
            'certificates',
        ]);
    });
}

public function down()
{
    Schema::table('teachers_details', function (Blueprint $table) {
        $table->string('organizations')->nullable();
        $table->string('titles')->nullable();
        $table->string('experience_from_dates')->nullable();
        $table->string('experience_to_dates')->nullable();
        $table->string('certificates')->nullable();
    });
}

};
