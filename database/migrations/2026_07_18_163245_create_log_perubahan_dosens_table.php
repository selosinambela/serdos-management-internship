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
        Schema::create('log_perubahan_dosens', function (Blueprint $table) {
            $table->id();
            $table->string('dosen_nidn')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->string('action'); // e.g., 'created', 'updated', 'deleted'
            $table->json('old_data')->nullable();
            $table->json('new_data')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            // Assuming nidn is the primary key in dosen table
            $table->foreign('dosen_nidn')->references('nidn')->on('dosen')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_perubahan_dosens');
    }
};
