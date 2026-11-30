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
        Schema::create('dosen', function (Blueprint $table) {

            $table->string('nidn', 10)->primary();

            $table->string('nama_penerima', 150);

            $table->string('npwp', 20)->nullable();

            $table->tinyInteger('kdgol')->unsigned();

            $table->smallInteger('mkgolthn')->unsigned()->nullable();

            $table->foreignId('id_pts')
                ->constrained('institusi', 'id_pts')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dosen');
    }
};
