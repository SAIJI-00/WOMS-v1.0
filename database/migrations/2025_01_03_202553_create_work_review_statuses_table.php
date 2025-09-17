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
        Schema::create('work_review_statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pra_id')->constrained('personnel_request_assessments');
            $table->timestamp('date_verified')->nullable();
            $table->timestamp('date_reviewed')->nullable();
            $table->timestamp('date_noted')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_review_statuses');
    }
};
