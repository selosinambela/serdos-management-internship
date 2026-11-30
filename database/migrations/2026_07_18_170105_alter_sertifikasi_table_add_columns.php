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
        Schema::table('sertifikasi', function (Blueprint $table) {
            $table->string('nomor_sertifikat', 50)->nullable()->after('nidn');
            $table->integer('tahun_sertifikasi')->nullable()->after('nomor_sertifikat');
            $table->string('nomor_peserta', 50)->nullable()->after('tahun_sertifikasi');
            
            $table->string('jenis_serdos', 50)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sertifikasi', function (Blueprint $table) {
            $table->dropColumn(['nomor_sertifikat', 'tahun_sertifikasi', 'nomor_peserta']);
            $table->string('jenis_serdos', 50)->nullable(false)->change();
        });
    }
};
