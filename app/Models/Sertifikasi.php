<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sertifikasi extends Model
{
    use HasFactory;
    protected $table = 'sertifikasi';

    protected $primaryKey = 'id_sertifikasi';

    protected $fillable = [
        'nidn',
        'jenis_serdos',
        'status',
        'nomor_sertifikat',
        'tahun_sertifikasi',
        'nomor_peserta'
    ];

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'nidn', 'nidn');
    }
}