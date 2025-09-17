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
        Schema::create('customizations', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['requestform', 'requestremark']);
            $table->enum('category', ['location', 'description', 'approvedR', 'disapprovedR', 'inprogressR', 'completedworkR', 'pendingworkR', 'closedworkR', 'majorworkR']);
            $table->string('content', 115)->unique(); // Limit content to 115 characters
            $table->timestamps();
            $table->softDeletes(); // Soft delete field
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customizations');
    }
};
