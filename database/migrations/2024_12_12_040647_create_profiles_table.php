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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Links to the 'users' table
            $table->string('fname');
            $table->string('midname')->nullable(); // Nullable middle name
            $table->string('lname');
            $table->string('prefix')->nullable(); // Nullable prefix (e.g., Dr., Mr.)
            $table->string('num', 11); // 11-digit number
            $table->string('department')->nullable(); // Nullable department
            $table->string('profile_image')->nullable(); // Store file path of profile image
            $table->string('e_signature')->nullable(); // Store file path of e-signature
            $table->timestamps(); // Created at and Updated at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
        Schema::dropIfExists('users');
    }
};
