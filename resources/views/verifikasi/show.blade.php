<x-app-layout>
    <div class="space-y-5">
        <div>
            <a href="{{ route('verifikator.verifikasi.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 mb-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Daftar Verifikasi
            </a>
            <h1 class="text-xl font-bold text-slate-900">Detail Transaksi #{{ $transaksi->id_transaksi }}</h1>
            <p class="mt-0.5 text-sm text-slate-500">{{ $transaksi->dosen?->nama_penerima }} &bull; {{ $transaksi->periode_pencairan?->format('F Y') }}</p>
        </div>

        <x-flash-alert/>

        <div class="grid gap-5 lg:grid-cols-[1fr_380px]">
            {{-- Kiri: Info & Rincian Keuangan --}}
            <div class="space-y-5">
                {{-- Data Dosen --}}
                <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5 space-y-3">
                    <h2 class="text-xs font-semibold uppercase tracking-widest text-slate-500">Informasi Dosen</h2>
                    @foreach([
                        ['Nama', $transaksi->dosen?->nama_penerima],
                        ['NIDN', $transaksi->nidn],
                        ['NPWP', $transaksi->dosen?->npwp],
                        ['Institusi', $transaksi->dosen?->institusi?->nama_pts],
                        ['Golongan', $transaksi->dosen?->kdgol],
                        ['Masa Kerja', $transaksi->dosen?->mkgolthn ? $transaksi->dosen->mkgolthn . ' Tahun' : null],
                    ] as [$label, $value])
                        <div class="flex items-center justify-between border-b border-slate-50 pb-2 last:border-0 last:pb-0">
                            <span class="text-xs text-slate-400">{{ $label }}</span>
                            <span class="text-sm font-medium text-slate-700">{{ $value ?? '—' }}</span>
                        </div>
                    @endforeach
                </div>

                {{-- Sertifikasi --}}
                @if($transaksi->dosen?->sertifikasi->isNotEmpty())
                    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5">
                        <h2 class="text-xs font-semibold uppercase tracking-widest text-slate-500 mb-3">Sertifikasi</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($transaksi->dosen->sertifikasi as $s)
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $s->status === 'aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $s->jenis_serdos }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Rincian Keuangan --}}
                <div class="rounded-2xl bg-slate-800 p-5 space-y-3 text-white">
                    <h2 class="text-xs font-semibold uppercase tracking-widest text-slate-400">Rincian Keuangan</h2>
                    <div class="flex justify-between"><span class="text-slate-300">Nilai Bruto</span><span class="font-mono font-semibold">Rp {{ number_format($transaksi->nilai_bruto, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-300">Tarif Pajak</span><span class="font-mono">{{ $transaksi->tarif_pajak ?? 0 }}%</span></div>
                    <div class="flex justify-between text-red-400"><span>Nilai Pajak</span><span class="font-mono">— Rp {{ number_format($transaksi->nilai_pajak, 0, ',', '.') }}</span></div>
                    <div class="border-t border-slate-600 pt-3 flex justify-between">
                        <span class="font-semibold text-slate-200">Gaji Bersih (Take Home)</span>
                        <span class="text-xl font-bold font-mono text-emerald-400">Rp {{ number_format($transaksi->nilai_rupiah, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Rekening --}}
                @if($transaksi->dosen?->rekening)
                    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5 space-y-2">
                        <h2 class="text-xs font-semibold uppercase tracking-widest text-slate-500 mb-3">Rekening Tujuan</h2>
                        @foreach([
                            ['Bank', $transaksi->dosen->rekening->nama_bank],
                            ['No. Rekening', $transaksi->dosen->rekening->nomor_rekening],
                            ['Atas Nama', $transaksi->dosen->rekening->nama_rekening],
                        ] as [$label, $value])
                            <div class="flex justify-between">
                                <span class="text-xs text-slate-400">{{ $label }}</span>
                                <span class="text-sm font-mono font-medium text-slate-700">{{ $value }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- SPM/SP2D --}}
                <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5 space-y-2">
                    <h2 class="text-xs font-semibold uppercase tracking-widest text-slate-500 mb-3">Dokumen</h2>
                    @foreach([
                        ['No. SPM', $transaksi->no_spm],
                        ['Tgl. SPM', $transaksi->tanggal_spm?->format('d/m/Y')],
                        ['No. SP2D', $transaksi->nomor_sp2d],
                        ['Tgl. SP2D', $transaksi->tanggal_sp2d?->format('d/m/Y')],
                    ] as [$label, $value])
                        <div class="flex justify-between">
                            <span class="text-xs text-slate-400">{{ $label }}</span>
                            <span class="text-sm font-mono text-slate-700">{{ $value ?? '—' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Kanan: Form Verifikasi --}}
            <div class="space-y-4">
                @php
                    $cls = match($transaksi->status_verifikasi) {
                        'disetujui' => 'bg-emerald-50 border-emerald-200 text-emerald-700',
                        'menunggu'  => 'bg-amber-50 border-amber-200 text-amber-700',
                        'revisi'    => 'bg-orange-50 border-orange-200 text-orange-700',
                        'ditolak'   => 'bg-red-50 border-red-200 text-red-700',
                        default     => 'bg-slate-50 border-slate-200 text-slate-600',
                    };
                @endphp
                <div class="rounded-2xl border px-4 py-3 {{ $cls }}">
                    <p class="text-xs font-semibold uppercase tracking-widest">Status Saat Ini</p>
                    <p class="text-lg font-bold mt-0.5 capitalize">{{ $transaksi->status_verifikasi }}</p>
                </div>

                @if($transaksi->status_verifikasi === 'menunggu')
                    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5">
                        <h2 class="text-sm font-semibold text-slate-800 mb-4">Keputusan Verifikasi</h2>
                        <form method="POST" action="{{ route('verifikator.verifikasi.proses', $transaksi->id_transaksi) }}" class="space-y-4" x-data="{ submitting: false }" @submit="submitting = true">
                            @csrf
                            <div class="space-y-2">
                                @foreach(['disetujui' => ['text' => 'Setujui Transaksi', 'color' => 'emerald'], 'revisi' => ['text' => 'Kembalikan untuk Revisi', 'color' => 'orange'], 'ditolak' => ['text' => 'Tolak Transaksi', 'color' => 'red']] as $val => $opt)
                                    <label class="flex items-center gap-3 rounded-xl border border-slate-200 px-4 py-3 cursor-pointer hover:bg-slate-50 transition-colors has-[:checked]:border-{{ $opt['color'] }}-300 has-[:checked]:bg-{{ $opt['color'] }}-50">
                                        <input type="radio" name="status" value="{{ $val }}" required class="accent-{{ $opt['color'] }}-500"/>
                                        <span class="text-sm font-medium text-slate-700">{{ $opt['text'] }}</span>
                                    </label>
                                @endforeach
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Catatan (Opsional)</label>
                                <textarea name="catatan" rows="3"
                                          class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"
                                          placeholder="Tambahkan catatan untuk admin..."></textarea>
                            </div>

                            <button type="submit"
                                    :disabled="submitting"
                                    :class="submitting ? 'opacity-75 cursor-not-allowed' : 'hover:bg-slate-900'"
                                    class="w-full rounded-xl bg-slate-800 py-3 text-sm font-semibold text-white shadow-sm transition-colors flex items-center justify-center gap-2">
                                <span x-show="!submitting">Proses Verifikasi</span>
                                <span x-show="submitting" style="display:none;" class="flex items-center gap-2">
                                    <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    Menyimpan...
                                </span>
                            </button>
                        </form>
                    </div>
                @else
                    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5">
                        <h2 class="text-xs font-semibold uppercase tracking-widest text-slate-500 mb-3">Riwayat Verifikasi</h2>
                        @if($transaksi->verifikasi)
                            <div class="space-y-2">
                                <div class="flex justify-between"><span class="text-xs text-slate-400">Verifikator</span><span class="text-sm font-medium text-slate-700">{{ $transaksi->verifikasi->verifier?->nama }}</span></div>
                                <div class="flex justify-between"><span class="text-xs text-slate-400">Waktu</span><span class="text-sm text-slate-600">{{ $transaksi->verifikasi->verified_at?->format('d/m/Y H:i') }}</span></div>
                                @if($transaksi->verifikasi->catatan)
                                    <div class="mt-2">
                                        <p class="text-xs text-slate-400 mb-1">Catatan</p>
                                        <p class="text-sm bg-slate-50 rounded-xl px-3 py-2 text-slate-700">{{ $transaksi->verifikasi->catatan }}</p>
                                    </div>
                                @endif
                            </div>
                        @else
                            <p class="text-sm text-slate-400">Belum ada riwayat verifikasi.</p>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
