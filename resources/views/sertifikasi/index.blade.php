<x-app-layout>
    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Master Data</p>
                <h1 class="mt-1 text-xl font-bold text-slate-900">Sertifikasi Dosen</h1>
            </div>
            <a href="{{ route('admin.sertifikasi.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-sky-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-sky-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Sertifikasi
            </a>
        </div>
        <x-flash-alert/>
        <form method="GET" action="{{ route('admin.sertifikasi.index') }}" class="rounded-2xl bg-white border border-slate-200 p-4 shadow-sm">
            <div class="flex gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama dosen / NIDN..."
                       class="flex-1 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"/>
                <select name="status" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="tidak aktif" {{ request('status') === 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
                <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">Cari</button>
                <a href="{{ route('admin.sertifikasi.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
            </div>
        </form>
        <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50">
                        <tr class="text-left text-[10px] font-semibold uppercase tracking-widest text-slate-500">
                            <th class="px-4 py-3">NIDN</th>
                            <th class="px-4 py-3">Nama Dosen</th>
                            <th class="px-4 py-3">Jenis Serdos</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($sertifikasi as $serd)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-4 py-3 font-mono text-slate-600">{{ $serd->nidn }}</td>
                                <td class="px-4 py-3 font-medium text-slate-800">{{ $serd->dosen?->nama_penerima ?? '—' }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $serd->jenis_serdos }}</td>
                                <td class="px-4 py-3">
                                    @php $cls = $serd->status === 'aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500'; @endphp
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $cls }}">{{ ucfirst($serd->status) }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('admin.sertifikasi.edit', $serd->id_sertifikasi) }}"
                                           class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.sertifikasi.destroy', $serd->id_sertifikasi) }}"
                                              onsubmit="return confirm('Hapus sertifikasi ini?')">
                                            @csrf @method('DELETE')
                                            <button class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-10 text-center text-sm text-slate-400">Tidak ada data sertifikasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($sertifikasi->hasPages())
                <div class="px-5 py-4 border-t border-slate-100">{{ $sertifikasi->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
