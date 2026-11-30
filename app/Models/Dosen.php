<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Dosen extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'dosen';

    protected $primaryKey = 'nidn';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'nidn',
        'nuptk',
        'nama_penerima',
        'npwp',
        'kdgol',
        'mkgolthn',
        'id_pts',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'kode_pos',
        'nomor_hp',
        'tahun_gapok',
        'gaji_pokok',
        'tunjangan_struk_fung',
        'tanggal_serdos',
        'is_kehormatan',
        'status_verifikasi',
        'catatan_verifikator',
        'status_serdos'
    ];

    public function institusi(): BelongsTo
    {
        return $this->belongsTo(Institusi::class, 'id_pts', 'id_pts');
    }

    public function rekening(): HasOne
    {
        return $this->hasOne(Rekening::class, 'nidn', 'nidn');
    }

    public function sertifikasi(): HasMany
    {
        return $this->hasMany(Sertifikasi::class, 'nidn', 'nidn');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(
            TransaksiPencairan::class,
            'nidn',
            'nidn'
        );
    }

    public function getTextStatusSerdosAttribute(): string
    {
        $status = [
            0 => 'Tugas Belajar',
            1 => 'Pindah',
            2 => 'Aktif',
            3 => 'Pensiun',
            4 => 'BKD Belum Terlapor',
            5 => 'Meninggal'
        ];

        return $status[$this->status_serdos] ?? '';
    }
}