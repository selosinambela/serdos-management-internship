<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('transaksi_pencairan', function (Blueprint $table) {
                $table->enum('status_verifikasi', ['draft', 'menunggu', 'disetujui', 'revisi', 'ditolak'])
                    ->default('draft')->change();
            });

            return;
        }

        DB::statement("ALTER TABLE transaksi_pencairan MODIFY status_verifikasi ENUM('draft', 'menunggu', 'disetujui', 'revisi', 'ditolak') DEFAULT 'draft'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('transaksi_pencairan', function (Blueprint $table) {
                $table->enum('status_verifikasi', ['menunggu', 'disetujui', 'revisi', 'ditolak'])
                    ->default('menunggu')->change();
            });

            return;
        }

        DB::statement("ALTER TABLE transaksi_pencairan MODIFY status_verifikasi ENUM('menunggu', 'disetujui', 'revisi', 'ditolak') DEFAULT 'menunggu'");
    }
};
