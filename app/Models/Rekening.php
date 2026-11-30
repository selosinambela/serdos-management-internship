<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rekening extends Model
{
    use HasFactory;
    protected $table = 'rekening';

    protected $primaryKey = 'id_rekening';

    protected $fillable = [
        'nidn',
        'nama_bank',
        'nomor_rekening',
        'nama_rekening'
    ];

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'nidn', 'nidn');
    }
}