<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpOffice\PhpSpreadsheet\IOFactory;

class TestExcel extends Command
{
    protected $signature = 'test:excel';
    protected $description = 'Test excel reading';

    public function handle()
    {
        $path = base_path('app/dummy-payments.xlsx');
        $spreadsheet = IOFactory::load($path);
        $this->info("Sheets: " . implode(", ", $spreadsheet->getSheetNames()));
        
        $this->info("Sheets: " . implode(", ", $spreadsheet->getSheetNames()));
        
        $sheet = $spreadsheet->getActiveSheet();
        
        $countSerdos = 0;
        $countTKGB = 0;
        $countOther = 0;
        
        foreach($sheet->getRowIterator(2) as $row) {
            $cellIter = $row->getCellIterator();
            $cellIter->setIterateOnlyExistingCells(false);
            $data = [];
            foreach ($cellIter as $cell) {
                $data[] = $cell->getValue();
            }
            $jenis = strtolower(trim($data[18] ?? ''));
            if ($jenis === 'serdos' || $jenis === 'tpd') {
                $countSerdos++;
            } elseif (str_contains($jenis, 'tkgb') || str_contains($jenis, 'guru besar') || str_contains($jenis, 'profesor')) {
                $countTKGB++;
            } else {
                $countOther++;
            }
        }
        $this->info("Serdos: $countSerdos, TKGB: $countTKGB, Other: $countOther");
    }
}
