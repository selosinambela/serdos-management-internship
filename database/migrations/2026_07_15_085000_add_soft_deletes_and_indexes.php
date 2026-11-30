<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds soft deletes to core tables and performance indexes.
     */
    public function up(): void
    {
        // Soft Deletes: dosen
        if (!Schema::hasColumn('dosen', 'deleted_at')) {
            Schema::table('dosen', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        // Soft Deletes: transaksi_pencairan
        if (!Schema::hasColumn('transaksi_pencairan', 'deleted_at')) {
            Schema::table('transaksi_pencairan', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        // Performance indexes on transaksi_pencairan
        Schema::table('transaksi_pencairan', function (Blueprint $table) {
            $table->index('status_verifikasi', 'idx_tp_status_verifikasi');
            $table->index('periode_pencairan', 'idx_tp_periode_pencairan');
            $table->index(['nidn', 'periode_pencairan'], 'idx_tp_nidn_periode');
        });

        // Performance index on verifikasi
        Schema::table('verifikasi', function (Blueprint $table) {
            $table->index('verified_by', 'idx_verifikasi_verified_by');
            $table->index('status', 'idx_verifikasi_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('verifikasi', function (Blueprint $table) {
            $table->dropIndex('idx_verifikasi_verified_by');
            $table->dropIndex('idx_verifikasi_status');
        });

        Schema::table('transaksi_pencairan', function (Blueprint $table) {
            $table->dropIndex('idx_tp_status_verifikasi');
            $table->dropIndex('idx_tp_periode_pencairan');
            $table->dropIndex('idx_tp_nidn_periode');
        });

        if (Schema::hasColumn('transaksi_pencairan', 'deleted_at')) {
            Schema::table('transaksi_pencairan', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }

        if (Schema::hasColumn('dosen', 'deleted_at')) {
            Schema::table('dosen', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};
