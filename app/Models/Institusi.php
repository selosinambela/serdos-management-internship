<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Institusi extends Model
{
    use HasFactory;
    protected $table = 'institusi';

    protected $primaryKey = 'id_pts';

    protected $fillable = [
        'nama_pts'
    ];

    public function dosen(): HasMany
    {
        return $this->hasMany(Dosen::class, 'id_pts', 'id_pts');
    }
}