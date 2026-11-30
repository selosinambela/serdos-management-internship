<x-app-layout>
    <div class="space-y-5">
        <div>
            <a href="{{ route('admin.transaksi.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 mb-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Daftar Transaksi
            </a>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-xl font-bold text-slate-900">Detail Transaksi #{{ $transaksi->id_transaksi }}</h1>
                    <p class="mt-0.5 text-sm text-slate-500">{{ $transaksi->dosen?->nama_penerima }} &bull; Periode {{ $transaksi->periode_pencairan?->format('F Y') }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    @if(in_array($transaksi->status_verifikasi, ['menunggu', 'revisi']))
                        <a href="{{ route('admin.transaksi.edit', $transaksi->id_transaksi) }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit
                        </a>
                    @endif
                    @if($transaksi->status_verifikasi === 'revisi')
                        <form method="POST" action="{{ route('admin.transaksi.kirim', $transaksi->id_transaksi) }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                Kirim Ulang
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <x-flash-alert/>

        @php
            $statusClass = match($transaksi->status_verifikasi) {
                'disetujui' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                'menunggu'  => 'bg-amber-100 text-amber-700 border-amber-200',
                'revisi'    => 'bg-orange-100 text-orange-700 border-orange-200',
                'ditolak'   => 'bg-red-100 text-red-700 border-red-200',
                default     => 'bg-slate-100 text-slate-600 border-slate-200',
            };
        @endphp

        <div class="rounded-2xl border px-5 py-4 {{ $statusClass }} flex items-center gap-3">
            <div class="font-semibold text-sm uppercase tracking-wider">Status: {{ $transaksi->status_verifikasi }}</div>
            @if($transaksi->verifikasi?->catatan)
                <div class="text-sm">— "{{ $transaksi->verifikasi->catatan }}"</div>
            @endif
        </div>

        <div class="grid gap-5 lg:grid-cols-2">
            {{-- Info Pencairan --}}
            <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5 space-y-3">
                <h2 class="text-xs font-semibold uppercase tracking-widest text-slate-500">Informasi Pencairan</h2>
                <div class="space-y-3">
                    @foreach([
                        ['label' => 'NIDN', 'value' => $transaksi->nidn, 'mono' => true],
                        ['label' => 'Nama Penerima', 'value' => $transaksi->dosen?->nama_penerima, 'mono' => false],
                        ['label' => 'Institusi', 'value' => $transaksi->dosen?->institusi?->nama_pts, 'mono' => false],
                        ['label' => 'Periode', 'value' => $transaksi->periode_pencairan?->format('F Y'), 'mono' => false],
                        ['label' => 'No. SPM', 'value' => $transaksi->no_spm, 'mono' => true],
                        ['label' => 'Tgl. SPM', 'value' => $transaksi->tanggal_spm?->format('d/m/Y'), 'mono' => false],
                        ['label' => 'No. SP2D', 'value' => $transaksi->nomor_sp2d, 'mono' => true],
                        ['label' => 'Tgl. SP2D', 'value' => $transaksi->tanggal_sp2d?->format('d/m/Y'), 'mono' => false],
                    ] as $row)
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-slate-400">{{ $row['label'] }}</span>
                            <span class="text-sm {{ $row['mono'] ? 'font-mono' : '' }} font-medium text-slate-700">{{ $row['value'] ?? '—' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Rincian Keuangan --}}
            <div class="space-y-4">
                <div class="rounded-2xl bg-slate-800 p-5 space-y-3 text-white">
                    <h2 class="text-xs font-semibold uppercase tracking-widest text-slate-400">Rincian Keuangan</h2>
                    <div class="flex justify-between">
                        <span class="text-sm text-slate-300">Nilai Bruto</span>
                        <span class="font-mono font-semibold">Rp {{ number_format($transaksi->nilai_bruto, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-slate-300">Tarif Pajak</span>
                        <span class="font-mono">{{ $transaksi->tarif_pajak ?? 0 }}%</span>
                    </div>
                    <div class="flex justify-between text-red-400">
                        <span class="text-sm">Nilai Pajak</span>
                        <span class="font-mono">— Rp {{ number_format($transaksi->nilai_pajak, 0, ',', '.') }}</span>
                    </div>
                    <div class="border-t border-slate-600 pt-3 flex justify-between">
                        <span class="font-semibold text-slate-200">Gaji Bersih (Take Home)</span>
                        <span class="text-xl font-bold font-mono text-emerald-400">Rp {{ number_format($transaksi->nilai_rupiah, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Info Rekening --}}
                @if($transaksi->dosen?->rekening)
                    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5">
                        <h2 class="text-xs font-semibold uppercase tracking-widest text-slate-500 mb-3">Rekening Tujuan</h2>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-xs text-slate-400">Bank</span>
                                <span class="text-sm font-semibold text-slate-800">{{ $transaksi->dosen->rekening->nama_bank }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-xs text-slate-400">No. Rekening</span>
                                <span class="text-sm font-mono text-slate-700">{{ $transaksi->dosen->rekening->nomor_rekening }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-xs text-slate-400">Atas Nama</span>
                                <span class="text-sm text-slate-700">{{ $transaksi->dosen->rekening->nama_rekening }}</span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-700">
                        ⚠ Dosen ini belum memiliki data rekening.
                        <a href="{{ route('admin.rekening.create', ['nidn' => $transaksi->nidn]) }}" class="underline font-semibold">Tambah sekarang</a>
                    </div>
                @endif

                {{-- Info Verifikasi --}}
                @if($transaksi->verifikasi)
                    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5">
                        <h2 class="text-xs font-semibold uppercase tracking-widest text-slate-500 mb-3">Riwayat Verifikasi</h2>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-xs text-slate-400">Diverifikasi oleh</span>
                                <span class="text-sm font-medium text-slate-700">{{ $transaksi->verifikasi->verifier?->nama ?? '—' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-xs text-slate-400">Waktu</span>
                                <span class="text-sm text-slate-600">{{ $transaksi->verifikasi->verified_at?->format('d/m/Y H:i') ?? '—' }}</span>
                            </div>
                            @if($transaksi->verifikasi->catatan)
                                <div>
                                    <p class="text-xs text-slate-400 mb-1">Catatan</p>
                                    <p class="text-sm text-slate-700 bg-slate-50 rounded-xl px-3 py-2">{{ $transaksi->verifikasi->catatan }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
