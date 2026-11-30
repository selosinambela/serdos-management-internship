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
        Schema::create('transaksi_pencairan', function (Blueprint $table) {

            $table->id('id_transaksi');

            $table->string('nidn', 10);

            $table->date('periode_pencairan');

            $table->unsignedBigInteger('nilai_bruto');

            $table->decimal('tarif_pajak', 5, 2)->nullable();

            $table->unsignedBigInteger('nilai_pajak')->default(0);

            $table->unsignedBigInteger('nilai_rupiah');

            $table->string('no_spm', 50)->nullable();

            $table->date('tanggal_spm')->nullable();

            $table->string('nomor_sp2d', 50)->nullable();

            $table->date('tanggal_sp2d')->nullable();

            $table->enum('status_verifikasi', [
                'menunggu',
                'disetujui',
                'revisi',
                'ditolak'
            ])->default('menunggu');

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
        Schema::dropIfExists('transaksi_pencairan');
    }
};
