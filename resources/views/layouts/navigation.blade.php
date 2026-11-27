@php
    $isAdmin = (auth()->user()->role ?? 'kasir') === 'admin';
@endphp

@if($isAdmin)
    {{-- ADMIN SIDEBAR: Frosted Dark Glass --}}
    <div
        x-show="sidebarOpen"
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-black/30 backdrop-blur-sm lg:hidden print:hidden"
        style="display: none;"
    ></div>

    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed inset-y-0 left-0 z-50 w-60 bg-slate-900/75 backdrop-blur-2xl border-r border-white/20 text-slate-200 flex flex-col justify-between transition-transform duration-200 lg:z-30 print:hidden shadow-[4px_0_24px_rgba(15,23,42,0.12)]"
    >
        <div>
            <div class="h-14 px-5 flex items-center justify-between border-b border-white/15">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 text-white">
                    <x-application-logo class="w-7 h-7 shadow-sm" />
                    <span class="font-bold tracking-tight text-sm">Laundry</span>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden text-slate-300 hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <nav class="p-3 space-y-1">
                <p class="px-3 pt-2 pb-1 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Panel Admin</p>

                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('dashboard') ? 'bg-white/20 backdrop-blur-md text-white border border-white/20 shadow-sm' : 'hover:bg-white/10 hover:text-white border border-transparent' }}">
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('layanan.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('layanan.*') ? 'bg-white/20 backdrop-blur-md text-white border border-white/20 shadow-sm' : 'hover:bg-white/10 hover:text-white border border-transparent' }}">
                    <span>Data Layanan</span>
                </a>

                <a href="{{ route('transaksi.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('transaksi.*') ? 'bg-white/20 backdrop-blur-md text-white border border-white/20 shadow-sm' : 'hover:bg-white/10 hover:text-white border border-transparent' }}">
                    <span>Rekap Transaksi Laundry</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-white/15 space-y-2.5 bg-white/5">
            <div class="text-xs">
                <p class="font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                <p class="text-slate-300/80 truncate">{{ Auth::user()->email }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('profile.edit') }}" class="flex-1 text-center py-1.5 rounded-xl bg-white/15 border border-white/15 text-xs font-medium text-white hover:bg-white/20">
                    Profil
                </a>
                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full py-1.5 rounded-xl bg-rose-500/20 border border-rose-400/25 text-xs font-medium text-rose-200 hover:bg-rose-500/30">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>
@else
    {{-- KASIR TOPBAR: Light Frosted Glass --}}
    <nav x-data="{ open: false }" class="bg-white/45 backdrop-blur-2xl border-b border-white/60 shadow-[0_2px_16px_rgba(13,148,136,0.05)] sticky top-0 z-30 print:hidden">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-14 flex items-center justify-between gap-4">
            <div class="flex items-center gap-5">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <x-application-logo class="w-7 h-7 shadow-sm" />
                    <span class="font-bold text-[#1C1C1E] tracking-tight text-sm">Laundry</span>
                    <span class="px-2 py-0.5 rounded-full bg-teal-500/15 border border-teal-500/20 text-teal-700 text-[10px] font-semibold">Kasir</span>
                </a>

                <div class="hidden md:flex items-center gap-1 p-1 rounded-full bg-white/45 backdrop-blur-md border border-white/60">
                    <a href="{{ route('dashboard') }}" class="px-3.5 py-1 rounded-full text-xs font-semibold transition-all {{ request()->routeIs('dashboard') ? 'bg-white/90 text-[#1C1C1E] shadow-sm' : 'text-slate-600 hover:text-[#1C1C1E]' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('layanan.index') }}" class="px-3.5 py-1 rounded-full text-xs font-semibold transition-all {{ request()->routeIs('layanan.*') ? 'bg-white/90 text-[#1C1C1E] shadow-sm' : 'text-slate-600 hover:text-[#1C1C1E]' }}">
                        Data Layanan
                    </a>
                    <a href="{{ route('transaksi.index') }}" class="px-3.5 py-1 rounded-full text-xs font-semibold transition-all {{ request()->routeIs('transaksi.index') ? 'bg-white/90 text-[#1C1C1E] shadow-sm' : 'text-slate-600 hover:text-[#1C1C1E]' }}">
                        Rekap Transaksi Laundry
                    </a>
                </div>
            </div>

            <div class="hidden md:flex items-center gap-3">
                <a href="{{ route('transaksi.create') }}" class="px-3.5 py-1.5 rounded-full bg-teal-600/90 backdrop-blur-md text-white text-xs font-semibold shadow-sm hover:bg-teal-600 transition-colors">
                    + Transaksi Baru
                </a>

                <x-dropdown align="right" width="48" contentClasses="py-1 bg-white/85 backdrop-blur-2xl border border-white/70">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-700 hover:text-[#1C1C1E]">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profil</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-rose-600">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <button type="button" @click="open = !open" class="md:hidden p-1.5 rounded-xl text-slate-700 hover:bg-white/50" aria-label="Menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path x-show="open" style="display: none;" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div x-show="open" style="display: none;" class="md:hidden border-t border-white/50 bg-white/70 backdrop-blur-2xl px-4 py-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-white/80 text-teal-700' : 'text-slate-700' }}">Dashboard</a>
            <a href="{{ route('layanan.index') }}" class="block px-3 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('layanan.*') ? 'bg-white/80 text-teal-700' : 'text-slate-700' }}">Data Layanan</a>
            <a href="{{ route('transaksi.index') }}" class="block px-3 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('transaksi.index') ? 'bg-white/80 text-teal-700' : 'text-slate-700' }}">Rekap Transaksi Laundry</a>
            <a href="{{ route('transaksi.create') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold text-teal-700 bg-teal-500/15">+ Transaksi Baru</a>
            <div class="pt-2 mt-2 border-t border-white/50 flex items-center justify-between text-xs text-slate-600 px-3">
                <a href="{{ route('profile.edit') }}" class="font-medium text-slate-800">Profil ({{ Auth::user()->name }})</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="font-semibold text-rose-600">Keluar</button>
                </form>
            </div>
        </div>
    </nav>
@endif
