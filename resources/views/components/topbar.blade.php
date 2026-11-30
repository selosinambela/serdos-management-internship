<header class="bg-white h-16 px-6 flex items-center justify-between shadow-sm shrink-0">
    <!-- Tombol Toggle Sidebar -->
    <button @click="sidebarOpen = !sidebarOpen" class="text-slate-500 hover:text-slate-800 p-2 rounded-md hover:bg-slate-50 transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>
    
    <div class="flex items-center gap-4">
        <!-- Notifikasi -->
        <div class="relative" x-data="{ notifOpen: false, unreadCount: {{ auth()->user()->unreadNotifications->count() }} }">
            <button @click="notifOpen = !notifOpen; if(unreadCount > 0) { fetch('{{ route('notifications.read') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } }).then(() => unreadCount = 0); }" @click.away="notifOpen = false" class="relative p-2 text-slate-500 hover:text-[#1e588f] transition-colors rounded-full hover:bg-slate-50">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                <span x-show="unreadCount > 0" class="absolute top-1 right-1 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
            </button>
            
            <!-- Dropdown Notifikasi -->
            <div x-show="notifOpen" x-transition style="display: none;" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg py-2 border border-slate-100 z-50 max-h-96 overflow-y-auto">
                <div class="px-4 py-2 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="font-bold text-slate-800 text-sm">Notifikasi</h3>
                </div>
                
                <div class="divide-y divide-slate-100">
                    @forelse(auth()->user()->notifications()->take(5)->get() as $notification)
                        <a href="{{ $notification->data['url'] ?? '#' }}" class="block px-4 py-3 hover:bg-slate-50 transition-colors {{ is_null($notification->read_at) ? 'bg-[#f8faff]' : '' }}">
                            <div class="flex items-start gap-3">
                                <div class="shrink-0 mt-0.5">
                                    @if(isset($notification->data['type']))
                                        @if($notification->data['type'] == 'success')
                                        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></div>
                                        @elseif($notification->data['type'] == 'warning')
                                        <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center text-orange-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg></div>
                                        @elseif($notification->data['type'] == 'danger')
                                        <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></div>
                                        @else
                                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                                        @endif
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-sm text-slate-700 leading-tight">{{ $notification->data['message'] ?? 'Ada pembaruan' }}</p>
                                    <span class="text-[10px] text-slate-400 mt-1 block">{{ $notification->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="px-4 py-6 text-center text-sm text-slate-500">Tidak ada notifikasi.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- User Menu -->
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" @click.away="open = false" class="flex items-center gap-3 hover:bg-slate-50 p-1.5 rounded-lg transition-colors cursor-pointer">
                <span class="text-sm font-semibold text-slate-700 hidden sm:block">{{ auth()->user()->nama ?? 'User' }}</span>
                <div class="w-9 h-9 rounded-full bg-[#1e588f] flex items-center justify-center text-white font-bold">
                    {{ substr(auth()->user()->nama ?? 'U', 0, 1) }}
                </div>
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="open" x-transition style="display: none;" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 border border-slate-100 z-50">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 font-semibold hover:bg-red-50">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
