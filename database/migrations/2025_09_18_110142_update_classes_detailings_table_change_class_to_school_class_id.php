<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('classes_detailings', function (Blueprint $table) {
            // Drop old "class" column
            $table->dropColumn('class');

            // Add new foreign key column
            $table->unsignedBigInteger('school_class_id')->after('id');

            // Add foreign key constraint
            $table->foreign('school_class_id')
                  ->references('id')->on('school_classes')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('classes_detailings', function (Blueprint $table) {
            // Rollback: remove new column and re-add old "class" column
            $table->dropForeign(['school_class_id']);
            $table->dropColumn('school_class_id');

            $table->string('class')->nullable();
        });
    }
};

