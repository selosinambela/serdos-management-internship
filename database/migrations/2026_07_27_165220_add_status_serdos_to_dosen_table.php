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
        Schema::table('dosen', function (Blueprint $table) {
            $table->tinyInteger('status_serdos')->nullable()->comment('0:Tugas Belajar, 1:Pindah, 2:Aktif, 3:Pensiun, 4:BKD Belum Terlapor, 5:Meninggal')->after('nama_penerima');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dosen', function (Blueprint $table) {
            //
        });
    }
};
