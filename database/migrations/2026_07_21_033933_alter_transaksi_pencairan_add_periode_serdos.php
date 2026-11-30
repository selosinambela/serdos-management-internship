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
        Schema::table('transaksi_pencairan', function (Blueprint $table) {
            if (!Schema::hasColumn('transaksi_pencairan', 'periode_serdos')) {
                $table->string('periode_serdos', 50)->nullable()->after('tanggal_sp2d');
            }
            if (!Schema::hasColumn('transaksi_pencairan', 'no_spm')) {
                $table->string('no_spm', 50)->nullable();
            }
            if (!Schema::hasColumn('transaksi_pencairan', 'tanggal_spm')) {
                $table->date('tanggal_spm')->nullable();
            }
            if (!Schema::hasColumn('transaksi_pencairan', 'nomor_sp2d')) {
                $table->string('nomor_sp2d', 50)->nullable();
            }
            if (!Schema::hasColumn('transaksi_pencairan', 'tanggal_sp2d')) {
                $table->date('tanggal_sp2d')->nullable();
            }
            if (!Schema::hasColumn('transaksi_pencairan', 'nilai_bruto')) {
                $table->unsignedBigInteger('nilai_bruto')->default(0);
            }
            if (!Schema::hasColumn('transaksi_pencairan', 'tarif_pajak')) {
                $table->decimal('tarif_pajak', 5, 2)->nullable();
            }
            if (!Schema::hasColumn('transaksi_pencairan', 'nilai_pajak')) {
                $table->unsignedBigInteger('nilai_pajak')->default(0);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksi_pencairan', function (Blueprint $table) {
            if (Schema::hasColumn('transaksi_pencairan', 'periode_serdos')) {
                $table->dropColumn('periode_serdos');
            }
        });
    }
};
