<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Slip Gaji - {{ $transaksi->dosen->nama_penerima }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #1e588f;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
            color: #1e588f;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 12px;
            color: #555;
        }
        .title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 20px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 4px 0;
            vertical-align: top;
        }
        .info-table .label {
            width: 150px;
            font-weight: bold;
        }
        .info-table .colon {
            width: 10px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .details-table th, .details-table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        .details-table th {
            background-color: #f4f4f4;
            font-weight: bold;
            color: #333;
        }
        .amount {
            text-align: right !important;
        }
        .total-row th, .total-row td {
            font-weight: bold;
            background-color: #eaf4fc;
        }
        .footer {
            margin-top: 40px;
            width: 100%;
        }
        .signature-area {
            float: right;
            width: 250px;
            text-align: center;
        }
        .signature-area p {
            margin: 0 0 60px;
        }
        .signature-line {
            border-top: 1px solid #333;
            padding-top: 5px;
            font-weight: bold;
        }
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header">
            <h1>KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI</h1>
            <h2>SERDOS MANAGEMENT SYSTEM</h2>
            <p>Jalan Contoh No. 1, Kota Demo</p>
        </div>

        <div class="title">
            SLIP TUNJANGAN PROFESI DOSEN (TPD)
        </div>

        <!-- Identitas Penerima -->
        <table class="info-table">
            <tr>
                <td class="label">Nama Dosen</td>
                <td class="colon">:</td>
                <td>{{ $transaksi->dosen->nama_penerima }}</td>
                <td class="label">Bulan/Tahun</td>
                <td class="colon">:</td>
                <td>{{ $transaksi->periode_pencairan->format('F Y') }}</td>
            </tr>
            <tr>
                <td class="label">NIDN</td>
                <td class="colon">:</td>
                <td>{{ $transaksi->nidn }}</td>
                <td class="label">Golongan</td>
                <td class="colon">:</td>
                <td>{{ $transaksi->dosen->kdgol ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Institusi (PTS)</td>
                <td class="colon">:</td>
                <td>{{ $transaksi->dosen->institusi->nama_pts ?? '-' }}</td>
                <td class="label">NPWP</td>
                <td class="colon">:</td>
                <td>{{ $transaksi->dosen->npwp ?? '-' }}</td>
            </tr>
        </table>

        <!-- Rincian Gaji -->
        <table class="details-table">
            <thead>
                <tr>
                    <th>Deskripsi Rincian</th>
                    <th class="amount">Nominal (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Tunjangan Kehormatan/Profesi Bruto</td>
                    <td class="amount">{{ number_format($transaksi->nilai_bruto, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Potongan PPh Pasal 21 ({{ number_format($transaksi->tarif_pajak, 0) }}%)</td>
                    <td class="amount">- {{ number_format($transaksi->nilai_pajak, 0, ',', '.') }}</td>
                </tr>
                <tr class="total-row">
                    <td>JUMLAH DITERIMA (TAKE HOME PAY)</td>
                    <td class="amount">{{ number_format($transaksi->nilai_rupiah, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Informasi Rekening -->
        <p style="font-size: 11px; margin-bottom: 30px;">
            <strong>Informasi Transfer:</strong><br>
            Bank: {{ $transaksi->dosen->rekening->nama_bank ?? '-' }}<br>
            No. Rekening: {{ $transaksi->dosen->rekening->nomor_rekening ?? '-' }}<br>
            Atas Nama: {{ $transaksi->dosen->rekening->nama_rekening ?? '-' }}
        </p>

        <!-- Tanda Tangan -->
        <div class="footer clearfix">
            <div class="signature-area">
                <p>Kota Demo, {{ \Carbon\Carbon::now()->format('d F Y') }}<br>Pejabat Pembuat Komitmen (PPK),</p>
                <div class="signature-line">
                    (Nama PPK Demo)<br>
                    NIP. DUMMY-PPK
                </div>
            </div>
        </div>
    </div>
</body>
</html>
