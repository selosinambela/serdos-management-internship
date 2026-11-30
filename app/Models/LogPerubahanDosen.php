<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogPerubahanDosen extends Model
{
    protected $fillable = [
        'dosen_nidn',
        'user_id',
        'action',
        'old_data',
        'new_data'
    ];

    protected $casts = [
        'old_data' => 'array',
        'new_data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_nidn', 'nidn');
    }
}
