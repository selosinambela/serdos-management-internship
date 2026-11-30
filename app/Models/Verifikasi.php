<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Verifikasi extends Model
{
    use HasFactory;
    protected $table = 'verifikasi';

    protected $primaryKey = 'id_verifikasi';

    protected $fillable = [
        'id_transaksi',
        'verified_by',
        'status',
        'catatan',
        'verified_at'
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(
            TransaksiPencairan::class,
            'id_transaksi',
            'id_transaksi'
        );
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'verified_by',
            'id'
        );
    }
}