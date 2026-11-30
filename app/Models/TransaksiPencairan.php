<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TransaksiPencairan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'transaksi_pencairan';

    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'nidn',
        'periode_pencairan',
        'nilai_bruto',
        'tarif_pajak',
        'nilai_pajak',
        'nilai_rupiah',
        'no_spm',
        'tanggal_spm',
        'nomor_sp2d',
        'tanggal_sp2d',
        'periode_serdos',
        'status_verifikasi',
        'batch_pengajuan_id'
    ];

    protected $casts = [
        'periode_pencairan' => 'date',
        'tanggal_spm' => 'date',
        'tanggal_sp2d' => 'date',
    ];

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'nidn', 'nidn');
    }

    public function verifikasi(): HasOne
    {
        return $this->hasOne(
            Verifikasi::class,
            'id_transaksi',
            'id_transaksi'
        );
    }

    public function batchPengajuan(): BelongsTo
    {
        return $this->belongsTo(BatchPengajuan::class, 'batch_pengajuan_id', 'id');
    }
}