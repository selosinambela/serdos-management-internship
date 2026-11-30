<?php

namespace App\Exports;

use App\Models\BatchPengajuan;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BatchExport implements FromQuery, WithHeadings, WithMapping
{
    protected $batch;

    public function __construct(BatchPengajuan $batch)
    {
        $this->batch = $batch;
    }

    public function query()
    {
        return $this->batch->transaksiPencairan()->with('dosen.institusi', 'dosen.rekening');
    }

    public function map($row): array
    {
        return [
            $row->dosen->nidn ?? '-',
            $row->dosen->nama_penerima ?? '-',
            isset($row->dosen->npwp) ? "'" . $row->dosen->npwp : '-',
            $row->dosen->institusi->nama_pts ?? '-',
            $row->dosen->rekening->nama_bank ?? '-',
            isset($row->dosen->rekening->nomor_rekening) ? "'" . $row->dosen->rekening->nomor_rekening : '-',
            $row->dosen->rekening->nama_rekening ?? '-',
            $row->periode_serdos ?? ($row->periode_pencairan ? date('Y-m-d', strtotime($row->periode_pencairan)) : '-'),
            $row->nilai_bruto ?? '-',
            $row->nilai_pajak ?? '-',
            $row->nilai_rupiah ?? '-',
            $row->status_verifikasi ?? '-'
        ];
    }

    public function headings(): array
    {
        return [
            'NIDN',
            'Nama Dosen',
            'NPWP',
            'Institusi',
            'Bank',
            'Nomor Rekening',
            'Nama Rekening',
            'Periode',
            'Nilai Bruto',
            'Pajak',
            'Nilai Rupiah',
            'Status'
        ];
    }
}
