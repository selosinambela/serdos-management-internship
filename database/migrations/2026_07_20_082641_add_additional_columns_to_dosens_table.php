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
            $table->string('nik')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat')->nullable();
            $table->string('kode_pos')->nullable();
            $table->string('nomor_hp')->nullable();
            $table->string('tahun_gapok')->nullable();
            $table->bigInteger('gaji_pokok')->nullable();
            $table->string('tunjangan_struk_fung')->nullable();
            $table->date('tanggal_serdos')->nullable();
            $table->boolean('is_kehormatan')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dosen', function (Blueprint $table) {
            $table->dropColumn([
                'nik', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'kode_pos', 
                'nomor_hp', 'tahun_gapok', 'gaji_pokok', 'tunjangan_struk_fung', 
                'tanggal_serdos', 'is_kehormatan'
            ]);
        });
    }
};
