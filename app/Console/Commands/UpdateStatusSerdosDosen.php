<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class UpdateStatusSerdosDosen extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dosen:update-status-serdos';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update status serdos dosen from Excel file in app folder';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filePath = app_path('dummy-status.xls');

        if (!file_exists($filePath)) {
            $this->error("File not found at: {$filePath}");
            return;
        }

        $this->info("Loading Excel file...");

        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();
            
            if (empty($rows)) {
                $this->error("File Excel kosong.");
                return;
            }

            // Find headers
            $headers = array_map('strtolower', array_map('trim', $rows[0]));
            
            $nidnIndex = array_search('nidn', $headers);
            $serdosIndex = array_search('serdos', $headers);
            
            if ($nidnIndex === false || $serdosIndex === false) {
                $this->error("Kolom 'nidn' atau 'serdos' tidak ditemukan di baris pertama Excel.");
                return;
            }

            $this->info("Updating data dosen...");
            $updatedCount = 0;
            $notFoundCount = 0;

            foreach ($rows as $index => $row) {
                if ($index === 0) continue; // Skip header

                $nidn = trim((string)($row[$nidnIndex] ?? ''));
                $serdos = trim((string)($row[$serdosIndex] ?? ''));

                if ($nidn !== '' && is_numeric($serdos)) {
                    $updated = \Illuminate\Support\Facades\DB::table('dosen')
                        ->where('nidn', $nidn)
                        ->update(['status_serdos' => (int) $serdos]);
                    
                    if ($updated) {
                        $updatedCount++;
                    } else {
                        $notFoundCount++;
                    }
                }
            }

            $this->info("Berhasil diupdate: {$updatedCount} dosen.");
            if ($notFoundCount > 0) {
                $this->warn("Tidak ditemukan/gagal update: {$notFoundCount} baris.");
            }

        } catch (\Exception $e) {
            $this->error("Terjadi kesalahan: " . $e->getMessage());
        }
    }
}
