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
        Schema::create('rekening', function (Blueprint $table) {

            $table->id('id_rekening');

            $table->string('nidn', 10)->unique();

            $table->string('nama_bank', 100);

            $table->string('nomor_rekening', 30);

            $table->string('nama_rekening', 150);

            $table->timestamps();

            $table->foreign('nidn')
                ->references('nidn')
                ->on('dosen')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekening');
    }
};
