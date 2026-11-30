<x-app-layout>
    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Master Data</p>
                <h1 class="mt-1 text-xl font-bold text-slate-900">Institusi (PTS)</h1>
            </div>
            <a href="{{ route('admin.institusi.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-sky-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-sky-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Institusi
            </a>
        </div>

        <x-flash-alert/>

        <form method="GET" action="{{ route('admin.institusi.index') }}" class="rounded-2xl bg-white border border-slate-200 p-4 shadow-sm">
            <div class="flex gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama institusi..."
                       class="flex-1 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"/>
                <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900 transition-colors">Cari</button>
                <a href="{{ route('admin.institusi.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors">Reset</a>
            </div>
        </form>

        <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <p class="text-sm text-slate-500">Total: <span class="font-semibold text-slate-800">{{ $institusi->total() }}</span> institusi</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50">
                        <tr class="text-left text-[10px] font-semibold uppercase tracking-widest text-slate-500">
                            <th class="px-4 py-3">ID PTS</th>
                            <th class="px-4 py-3">Nama Institusi</th>
                            <th class="px-4 py-3">Jumlah Dosen</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($institusi as $inst)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-4 py-3 font-mono text-slate-600">{{ $inst->id_pts }}</td>
                                <td class="px-4 py-3 font-medium text-slate-800">{{ $inst->nama_pts }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-sky-50 px-2.5 py-0.5 text-xs font-semibold text-sky-700">
                                        {{ $inst->dosen_count }} dosen
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('admin.institusi.edit', $inst->id_pts) }}"
                                           class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.institusi.destroy', $inst->id_pts) }}"
                                              onsubmit="return confirm('Hapus institusi {{ addslashes($inst->nama_pts) }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-10 text-center text-sm text-slate-400">Tidak ada data institusi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($institusi->hasPages())
                <div class="px-5 py-4 border-t border-slate-100">{{ $institusi->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
