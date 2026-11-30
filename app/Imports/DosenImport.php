<?php

namespace App\Imports;

use App\Models\Dosen;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DosenImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Skip baris jika nidn atau nama_penerima kosong
        if (empty($row['nidn']) || empty($row['nama_penerima'])) {
            return null;
        }

        return new Dosen([
            'nidn' => $row['nidn'],
            'nuptk' => $row['nuptk'] ?? null,
            'nama_penerima' => $row['nama_penerima'],
            'id_pts' => $row['id_pts'] ?? null,
            'nama_pts' => $row['nama_pts'] ?? null,
            'kdgol' => $row['kdgol'] ?? null,
            'mkgolthn' => $row['mkgolthn'] ?? 0,
            'mkgolbln' => $row['mkgolbln'] ?? 0,
        ]);
    }
}
