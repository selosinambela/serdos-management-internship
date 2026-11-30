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
        Schema::create('sertifikasi', function (Blueprint $table) {

            $table->id('id_sertifikasi');

            $table->string('nidn', 10);

            $table->string('jenis_serdos', 50);

            $table->enum('status', [
                'aktif',
                'tidak aktif'
            ])->default('aktif');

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
        Schema::dropIfExists('sertifikasi');
    }
};
