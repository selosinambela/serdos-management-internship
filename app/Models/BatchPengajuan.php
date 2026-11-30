<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BatchPengajuan extends Model
{
    use HasFactory;

    protected $table = 'batch_pengajuans';

    protected $fillable = [
        'nama_batch',
        'bank',
        'status',
        'catatan'
    ];

    public function transaksiPencairan(): HasMany
    {
        return $this->hasMany(TransaksiPencairan::class, 'batch_pengajuan_id', 'id');
    }
}
