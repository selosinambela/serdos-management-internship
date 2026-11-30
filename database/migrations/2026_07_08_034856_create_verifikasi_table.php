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
        Schema::create('verifikasi', function (Blueprint $table) {

            $table->id('id_verifikasi');

            $table->unsignedBigInteger('id_transaksi')->unique();

            $table->unsignedBigInteger('verified_by');

            $table->enum('status', [
                'disetujui',
                'revisi',
                'ditolak'
            ]);

            $table->text('catatan')->nullable();

            $table->timestamp('verified_at')->nullable();

            $table->timestamps();

            $table->foreign('id_transaksi')
                ->references('id_transaksi')
                ->on('transaksi_pencairan')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('verified_by')
                ->references('id')
                ->on('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verifikasi');
    }
};
