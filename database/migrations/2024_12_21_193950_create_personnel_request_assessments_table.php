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
        Schema::create('personnel_request_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ara_id')->constrained('admin_request_assessments')->onDelete('cascade');
            $table->enum('status', ['inprogresswork', 'pendingwork', 'closedwork','majorwork','completedwork']);
            $table->text('remarks',115);
            $table->boolean('pending_start')->default(false);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personnel_request_assessments');
    }
};
