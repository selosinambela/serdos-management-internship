<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\InstitusiController;
use App\Http\Controllers\RekeningController;
use App\Http\Controllers\SertifikasiController;
use App\Http\Controllers\TransaksiPencairanController;
use App\Http\Controllers\VerifikasiController;
use App\Http\Controllers\VerifikasiDosenController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman utama redirect ke dashboard atau login
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Dashboard — semua user terautentikasi
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/export', [DashboardController::class, 'exportCsv'])->name('dashboard.export');
    Route::post('/notifications/mark-as-read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ─────────────────────────────────────────────
// ROUTES ADMIN
// ─────────────────────────────────────────────
Route::middleware(['auth', 'role:Admin Keuangan'])->prefix('admin')->name('admin.')->group(function () {

    // Data Dosen (NIDN sebagai key)
    Route::get('dosen', [DosenController::class, 'index'])->name('dosen.index');
    Route::get('dosen/create', [DosenController::class, 'create'])->name('dosen.create');
    Route::post('dosen', [DosenController::class, 'store'])->name('dosen.store');
    Route::get('dosen/{dosen}', [DosenController::class, 'show'])->name('dosen.show');
    Route::get('dosen/{dosen}/edit', [DosenController::class, 'edit'])->name('dosen.edit');
    Route::patch('dosen/{dosen}', [DosenController::class, 'update'])->name('dosen.update');
    Route::delete('dosen/{dosen}', [DosenController::class, 'destroy'])->name('dosen.destroy');
    Route::post('dosen/import', [DosenController::class, 'importExcel'])->name('dosen.import');

    // Data Institusi
    Route::get('institusi', [InstitusiController::class, 'index'])->name('institusi.index');
    Route::get('institusi/create', [InstitusiController::class, 'create'])->name('institusi.create');
    Route::post('institusi', [InstitusiController::class, 'store'])->name('institusi.store');
    Route::get('institusi/{institusi}/edit', [InstitusiController::class, 'edit'])->name('institusi.edit');
    Route::patch('institusi/{institusi}', [InstitusiController::class, 'update'])->name('institusi.update');
    Route::delete('institusi/{institusi}', [InstitusiController::class, 'destroy'])->name('institusi.destroy');

    // Data Rekening
    Route::resource('rekening', RekeningController::class)->except(['show']);

    // Data Sertifikasi
    Route::resource('sertifikasi', SertifikasiController::class)->except(['show']);

    // Transaksi Pencairan
    Route::get('transaksi/batch', [TransaksiPencairanController::class, 'indexBatch'])->name('transaksi.batch.index');
    Route::get('transaksi/batch/{batch}/export', [TransaksiPencairanController::class, 'exportExcel'])->name('transaksi.batch.export');
    
    Route::resource('transaksi', TransaksiPencairanController::class);
    Route::post('transaksi/import', [TransaksiPencairanController::class, 'importExcel'])
        ->name('transaksi.import');
    Route::post('transaksi/import-serdos', [TransaksiPencairanController::class, 'importStatusSerdos'])
        ->name('transaksi.import_serdos');
    Route::post('transaksi/kirim-massal', [TransaksiPencairanController::class, 'kirimVerifikasiMassal'])
        ->name('transaksi.kirim_massal');
    Route::post('transaksi/{transaksi}/kirim', [TransaksiPencairanController::class, 'kirimVerifikasi'])
        ->name('transaksi.kirim');
    Route::get('transaksi/{transaksi}/slip', [TransaksiPencairanController::class, 'cetakSlip'])
        ->name('transaksi.slip');

    // Manajemen User
    Route::resource('users', UserController::class)->except(['show']);

    // Pengaturan
    Route::get('pengaturan', function () {
        return view('pengaturan.index');
    })->name('pengaturan.index');

    // Fallback POST route for cached browser forms
    Route::post('pengaturan', function (\Illuminate\Http\Request $request) {
        // Map old field names to new ones required by PasswordController
        if ($request->has('new_password')) {
            $request->merge([
                'password' => $request->new_password,
                'password_confirmation' => $request->new_password_confirmation,
            ]);
        }
        return app(\App\Http\Controllers\Auth\PasswordController::class)->update($request);
    });
});

// ─────────────────────────────────────────────
// ROUTES VERIFIKATOR
// ─────────────────────────────────────────────
Route::middleware(['auth', 'role:Verifikator'])->prefix('verifikator')->name('verifikator.')->group(function () {
    Route::get('dashboard', [VerifikasiController::class, 'dashboard'])->name('dashboard');
    Route::get('verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');
    Route::get('verifikasi/riwayat', [VerifikasiController::class, 'riwayat'])->name('verifikasi.riwayat');
    Route::get('verifikasi/{transaksi}', [VerifikasiController::class, 'show'])->name('verifikasi.show');
    Route::post('verifikasi/{transaksi}/proses', [VerifikasiController::class, 'proses'])->name('verifikasi.proses');
        
    // Batch
    Route::post('verifikasi/batch/{batch}/proses', [VerifikasiController::class, 'prosesBatch'])->name('verifikasi.proses_batch');
    Route::post('verifikasi/batch/individu/{transaksi}', [VerifikasiController::class, 'prosesIndividu'])->name('verifikasi.proses_individu');

    // Verifikasi Dosen
    Route::get('dosen', [VerifikasiDosenController::class, 'index'])->name('dosen.index');
    Route::post('dosen/{nidn}/proses', [VerifikasiDosenController::class, 'proses'])->name('dosen.proses');

    // Pengaturan
    Route::get('pengaturan', function () {
        return view('verifikasi.pengaturan');
    })->name('pengaturan.index');

    // Fallback POST route for cached browser forms
    Route::post('pengaturan', function (\Illuminate\Http\Request $request) {
        if ($request->has('new_password')) {
            $request->merge([
                'password' => $request->new_password,
                'password_confirmation' => $request->new_password_confirmation,
            ]);
        }
        return app(\App\Http\Controllers\Auth\PasswordController::class)->update($request);
    });
});

require __DIR__ . '/auth.php';
