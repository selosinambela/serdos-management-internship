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
            Schema::table('dosen', function (Blueprint $table) {
                $table->enum('status_verifikasi', ['menunggu', 'disetujui', 'ditolak', 'revisi', 'pengajuan_hapus'])
                    ->default('disetujui')->change();
            });

            return;
        }

        // Ubah enum untuk menambahkan status pengajuan_hapus
        DB::statement("ALTER TABLE dosen MODIFY COLUMN status_verifikasi ENUM('menunggu', 'disetujui', 'ditolak', 'revisi', 'pengajuan_hapus') DEFAULT 'disetujui'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('dosen', function (Blueprint $table) {
                $table->enum('status_verifikasi', ['menunggu', 'disetujui', 'ditolak', 'revisi'])
                    ->default('disetujui')->change();
            });

            return;
        }

        // Kembalikan ke enum semula (perhatian: data dengan status pengajuan_hapus mungkin bermasalah saat down, idealnya diupdate dulu sebelum down)
        DB::statement("ALTER TABLE dosen MODIFY COLUMN status_verifikasi ENUM('menunggu', 'disetujui', 'ditolak', 'revisi') DEFAULT 'disetujui'");
    }
};
