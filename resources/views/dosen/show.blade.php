<x-app-layout>
    <div class="space-y-5">
        {{-- Breadcrumb --}}
        <div>
            <a href="{{ route('admin.dosen.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 transition-colors mb-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Daftar Dosen
            </a>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-xl font-bold text-slate-900">{{ $dosen->nama_penerima }}</h1>
                    <p class="mt-0.5 text-sm text-slate-500 font-mono">NIDN: {{ $dosen->nidn }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.dosen.edit', $dosen->nidn) }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit
                    </a>
                    <form method="POST" action="{{ route('admin.dosen.destroy', $dosen->nidn) }}"
                          onsubmit="return confirm('Yakin ingin menghapus dosen ini?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-red-50 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-100 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="grid gap-5 lg:grid-cols-3">
            {{-- Info Utama --}}
            <div class="lg:col-span-1 space-y-4">
                <div class="rounded-xl bg-white border border-slate-200 shadow-sm p-5 space-y-3">
                    <h2 class="text-xs font-semibold uppercase tracking-widest text-slate-500">Informasi Dosen</h2>
                    <div class="space-y-2.5">
                        <div>
                            <p class="text-xs text-slate-400">NIDN</p>
                            <p class="text-sm font-mono font-semibold text-slate-800">{{ $dosen->nidn }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400">Nama Penerima</p>
                            <p class="text-sm font-semibold text-slate-800">{{ $dosen->nama_penerima }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400">NPWP</p>
                            <p class="text-sm font-mono text-slate-700">{{ $dosen->npwp ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400">Kode Golongan</p>
                            <p class="text-sm font-semibold text-slate-800">{{ $dosen->kdgol }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400">Masa Kerja</p>
                            <p class="text-sm text-slate-700">{{ $dosen->mkgolthn ? $dosen->mkgolthn . ' Tahun' : '—' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400">Institusi (PTS)</p>
                            <p class="text-sm font-medium text-slate-700">{{ $dosen->institusi?->nama_pts ?? '—' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Rekening --}}
                <div class="rounded-xl bg-white border border-slate-200 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-xs font-semibold uppercase tracking-widest text-slate-500">Rekening</h2>
                        @unless($dosen->rekening)
                            <a href="{{ route('admin.rekening.create', ['nidn' => $dosen->nidn]) }}"
                               class="text-xs font-semibold text-sky-600 hover:text-sky-700">+ Tambah</a>
                        @endunless
                    </div>
                    @if($dosen->rekening)
                        <div class="space-y-2">
                            <div>
                                <p class="text-xs text-slate-400">Bank</p>
                                <p class="text-sm font-semibold text-slate-800">{{ $dosen->rekening->nama_bank }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">No. Rekening</p>
                                <p class="text-sm font-mono text-slate-700">{{ $dosen->rekening->nomor_rekening }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">Atas Nama</p>
                                <p class="text-sm text-slate-700">{{ $dosen->rekening->nama_rekening }}</p>
                            </div>
                            <a href="{{ route('admin.rekening.edit', $dosen->rekening->id_rekening) }}"
                               class="inline-block mt-1 text-xs font-semibold text-slate-500 hover:text-sky-600">Edit rekening →</a>
                        </div>
                    @else
                        <p class="text-sm text-slate-400">Belum ada data rekening.</p>
                    @endif
                </div>
            </div>

            {{-- Sertifikasi & Transaksi --}}
            <div class="lg:col-span-2 space-y-4">
                {{-- Sertifikasi --}}
                <div class="rounded-xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-sm font-semibold text-slate-800">Sertifikasi</h2>
                        <a href="{{ route('admin.sertifikasi.create', ['nidn' => $dosen->nidn]) }}"
                           class="text-xs font-semibold text-sky-600 hover:text-sky-700">+ Tambah</a>
                    </div>
                    @if($dosen->sertifikasi->isNotEmpty())
                        <div class="divide-y divide-slate-100">
                            @foreach($dosen->sertifikasi as $serd)
                                <div class="px-5 py-3 flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-slate-800">{{ $serd->jenis_serdos }}</p>
                                    </div>
                                    @php
                                        $cls = $serd->status === 'aktif'
                                            ? 'bg-emerald-100 text-emerald-700'
                                            : 'bg-slate-100 text-slate-500';
                                    @endphp
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $cls }}">
                                        {{ ucfirst($serd->status) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="px-5 py-6 text-center text-sm text-slate-400">Belum ada data sertifikasi.</p>
                    @endif
                </div>

                {{-- Riwayat Transaksi --}}
                <div class="rounded-xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-sm font-semibold text-slate-800">Riwayat Transaksi Pencairan</h2>
                        <a href="{{ route('admin.transaksi.create') }}"
                           class="text-xs font-semibold text-sky-600 hover:text-sky-700">+ Buat Transaksi</a>
                    </div>
                    @if($dosen->transaksi->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-100 text-sm">
                                <thead class="bg-slate-50 text-left text-[10px] font-semibold uppercase tracking-widest text-slate-500">
                                    <tr>
                                        <th class="px-4 py-3">Periode</th>
                                        <th class="px-4 py-3">Nilai Bruto</th>
                                        <th class="px-4 py-3">Nilai Bersih</th>
                                        <th class="px-4 py-3">Status</th>
                                        <th class="px-4 py-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($dosen->transaksi as $t)
                                        <tr class="hover:bg-slate-50/60">
                                            <td class="px-4 py-3">{{ $t->periode_pencairan?->format('M Y') }}</td>
                                            <td class="px-4 py-3 font-mono">Rp {{ number_format($t->nilai_bruto, 0, ',', '.') }}</td>
                                            <td class="px-4 py-3 font-mono font-semibold">Rp {{ number_format($t->nilai_rupiah, 0, ',', '.') }}</td>
                                            <td class="px-4 py-3">
                                                @php
                                                    $cls = match($t->status_verifikasi) {
                                                        'disetujui' => 'bg-emerald-100 text-emerald-700',
                                                        'menunggu'  => 'bg-amber-100 text-amber-700',
                                                        'revisi'    => 'bg-orange-100 text-orange-700',
                                                        'ditolak'   => 'bg-red-100 text-red-700',
                                                        default     => 'bg-slate-100 text-slate-600',
                                                    };
                                                @endphp
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $cls }}">
                                                    {{ $t->status_verifikasi }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3">
                                                <a href="{{ route('admin.transaksi.show', $t->id_transaksi) }}"
                                                   class="text-xs font-semibold text-sky-600 hover:text-sky-700">Detail</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="px-5 py-6 text-center text-sm text-slate-400">Belum ada transaksi pencairan.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
