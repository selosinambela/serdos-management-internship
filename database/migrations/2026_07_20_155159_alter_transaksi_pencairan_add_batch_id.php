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
            $table->unsignedBigInteger('batch_pengajuan_id')->nullable();
            $table->foreign('batch_pengajuan_id')->references('id')->on('batch_pengajuans')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksi_pencairan', function (Blueprint $table) {
            $table->dropForeign(['batch_pengajuan_id']);
            $table->dropColumn('batch_pengajuan_id');
        });
    }
};
