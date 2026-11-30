# SERDOS Management System

Sistem manajemen dan verifikasi tunjangan dosen berbasis web yang dikembangkan sebagai proyek Praktik Kerja Lapangan (PKL). Aplikasi mendukung pengelolaan data dosen, sertifikasi, rekening, pengajuan pencairan, serta proses verifikasi oleh pengguna dengan peran yang berbeda.

Repository ini berisi source code dan data demonstrasi sintetis. Nama, identitas, alamat, rekening, dan dokumen contoh tidak mewakili orang maupun instansi nyata.

## Fitur utama

- Autentikasi, profil pengguna, serta akses Admin Keuangan dan Verifikator.
- Dashboard statistik, grafik, pencarian, filter, dan ekspor CSV.
- Pengelolaan dosen, institusi, rekening, dan sertifikasi.
- Impor spreadsheet dosen, transaksi, dan status sertifikasi.
- Pengajuan pencairan individual maupun batch, verifikasi, revisi, dan penolakan.
- Riwayat verifikasi, notifikasi, serta persetujuan perubahan/penghapusan data dosen.
- Ekspor batch Excel dan cetak slip PDF.

## Teknologi

- PHP 8.2 dan Laravel 12
- Blade, Tailwind CSS, Alpine.js, dan Vite
- Chart.js untuk grafik
- SQLite untuk instalasi lokal
- Laravel Excel untuk spreadsheet dan Dompdf untuk PDF

## Prasyarat

- PHP 8.2 beserta ekstensi yang diminta Composer, termasuk PDO SQLite, GD, ZIP, mbstring, dan XML.
- Composer 2.
- Node.js 22.12+ beserta npm untuk membangun aset Vite.
- Git.

## Instalasi lokal

Jalankan perintah berikut di terminal:

```sh
git clone https://github.com/selosinambela/serdos-management-internship.git
cd serdos-management-internship
php scripts/prepare-local.php
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
npm ci
npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

Buka http://127.0.0.1:8000. Hentikan server dengan **Ctrl+C** pada terminal yang menjalankannya.

Script persiapan membuat direktori runtime, menyalin `.env.example` menjadi `.env` bila belum ada, dan membuat database SQLite kosong bila belum ada. Script tidak menimpa environment atau database yang sudah tersedia. Konfigurasi contoh menggunakan `APP_ENV=local` dan SQLite; lokasi database otomatis mengarah ke `database/database.sqlite`. Jangan arahkan instalasi demo ke database operasional.

Jika Composer melaporkan ekstensi PHP yang belum aktif, aktifkan ekstensi tersebut pada PHP CLI sebelum melanjutkan. Jangan melewati pemeriksaan kebutuhan ekstensi.

### Akun demonstrasi

`php artisan db:seed` membuat dua akun dummy:

| Peran | Email | Password |
| --- | --- | --- |
| Admin Keuangan | `admin@example.test` | Ditentukan sendiri melalui prompt tersembunyi |
| Verifikator | `verifikator@example.test` | Ditentukan sendiri melalui prompt tersembunyi |

Masukkan password unik minimal 12 karakter ketika diminta. Tidak ada password akun bawaan di source code. Untuk instalasi noninteraktif, isi `DEMO_ADMIN_PASSWORD` dan `DEMO_VERIFIER_PASSWORD` hanya pada environment lokal sebelum menjalankan seeder. Seeder tidak mengganti password akun yang sudah ada dan hanya dapat digunakan pada environment `local` atau `testing`.

### Data dummy opsional

Instalasi awal hanya membuat peran dan akun demo. Untuk menambahkan 6 dosen sintetis beserta institusi, rekening, sertifikasi, dan transaksi draft:

```sh
php artisan db:seed --class=DummyDataSeeder
```

Seluruh identitas demo menggunakan penanda `DUMMY` atau `Contoh`. Menjalankan seeder kembali tidak menggandakan data. `RealDataSeeder` dipertahankan sebagai alias kompatibilitas untuk dataset dummy yang sama; tidak membaca spreadsheet operasional.

### Pengembangan dan queue

Untuk perubahan frontend, jalankan `npm run dev` pada terminal terpisah. Jalankan `php artisan queue:work` pada terminal lain bila menggunakan proses antrean. Hentikan masing-masing proses dengan **Ctrl+C**.

Fitur impor tetap tersedia melalui aplikasi. File spreadsheet lokal tidak disertakan dalam repository. Utilitas CLI `test:excel` dan `dosen:update-status-serdos` memakai nama file contoh `app/dummy-payments.xlsx` dan `app/dummy-status.xls`; sediakan data sintetis dengan format kolom yang sesuai sebelum memakai utilitas tersebut.

## Struktur utama

- `app/`: controller, model, impor/ekspor, job, dan notifikasi.
- `resources/`: template Blade, CSS, dan JavaScript.
- `routes/`: rute web dan autentikasi.
- `database/migrations/`: definisi dan perubahan skema.
- `database/seeders/` dan `database/factories/`: data demonstrasi dan pengujian sintetis.
- `scripts/prepare-local.php`: persiapan direktori runtime lokal.

## Pengelolaan data dan konfigurasi

Environment lokal, database, dokumen, spreadsheet, storage, dependensi, hasil build, dan catatan internal dikecualikan melalui `.gitignore`. Jalankan Composer dan npm untuk memasang dependensi serta membangun aset setelah clone.

Password literal pada pengujian/factory adalah fixture dummy pengujian, bukan kredensial akun seeder. Dataset demo tidak cocok untuk pembayaran nyata. Repository ini merupakan proyek pembelajaran dan demonstrasi PKL.
