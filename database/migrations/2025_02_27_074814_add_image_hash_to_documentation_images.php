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
        Schema::table('documentation_images', function (Blueprint $table) {
            $table->string('image_hash')->unique()->after('image_path')->nullable(); // Add the new column
        });
    }

    public function down()
    {
        Schema::table('documentation_images', function (Blueprint $table) {
            $table->dropColumn('image_hash'); // Rollback the column if needed
        });
    }
};
