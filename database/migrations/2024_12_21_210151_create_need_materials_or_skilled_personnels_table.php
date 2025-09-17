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
        Schema::create('need_materials_or_skilled_personnels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ara_id')->constrained('admin_request_assessments')->onDelete('cascade');
            $table->enum('need_type', ['materials','skilledpersonnels']);
            $table->text('description');
            $table->integer('quantity');
            $table->string('unit');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('need_materials_or_skilled_personnels');
    }
};
