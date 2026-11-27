@php
    $isAdmin = (auth()->user()->role ?? 'kasir') === 'admin';
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4 w-full">
            <h2 class="font-semibold text-base sm:text-lg text-[#1C1C1E] tracking-tight">
                {{ $isAdmin ? 'Laporan & Rekap Transaksi' : 'Rekap Transaksi Laundry' }}
            </h2>
            <div class="flex items-center gap-2 print:hidden">
                @if($isAdmin)
                    <button type="button" onclick="window.print()" class="px-3.5 py-1.5 rounded-full glass-panel text-[#1C1C1E] text-xs font-semibold hover:bg-white/70 transition-colors">
                        Cetak Laporan
                    </button>
                @endif
                <a href="{{ route('transaksi.create') }}" class="px-4 py-1.5 {{ $isAdmin ? 'bg-[#007AFF]/90 hover:bg-[#007AFF]' : 'bg-teal-600/90 hover:bg-teal-600' }} backdrop-blur-md text-white text-xs sm:text-sm font-semibold rounded-full shadow-sm transition-colors">
                    + Transaksi Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8 {{ $isAdmin ? 'max-w-6xl' : 'max-w-5xl' }} mx-auto px-4 sm:px-6 space-y-5">
        @if(session('success'))
            <div class="p-3.5 rounded-2xl bg-emerald-500/15 backdrop-blur-xl border border-emerald-400/30 text-emerald-900 text-sm print:hidden">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" action="{{ route('transaksi.index') }}" class="glass-panel p-4 rounded-[22px] space-y-3 print:hidden">
            <div class="grid grid-cols-1 sm:grid-cols-2 {{ $isAdmin ? 'lg:grid-cols-5' : 'lg:grid-cols-4' }} gap-3">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama / no HP..."
                    class="rounded-xl glass-input text-sm"
                >

                <select name="status" class="rounded-xl glass-input text-sm">
                    <option value="">Semua Status</option>
                    <option value="Proses" {{ request('status') === 'Proses' ? 'selected' : '' }}>Proses</option>
                    <option value="Selesai" {{ request('status') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>

                <select name="layanan_id" class="rounded-xl glass-input text-sm">
                    <option value="">Semua Layanan</option>
                    @foreach($layanans as $layanan)
                        <option value="{{ $layanan->id }}" {{ (string) request('layanan_id') === (string) $layanan->id ? 'selected' : '' }}>
                            {{ $layanan->nama_layanan }}
                        </option>
                    @endforeach
                </select>

                @if($isAdmin)
                    <input type="date" name="dari_tanggal" value="{{ request('dari_tanggal') }}" class="rounded-xl glass-input text-sm" title="Dari tanggal">
                @endif

                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 px-4 py-2 {{ $isAdmin ? 'bg-[#007AFF]/90 hover:bg-[#007AFF]' : 'bg-teal-600/90 hover:bg-teal-600' }} text-white rounded-full text-xs font-semibold shadow-sm transition-colors">
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'status', 'layanan_id', 'dari_tanggal', 'sampai_tanggal']))
                        <a href="{{ route('transaksi.index') }}" class="px-3.5 py-2 rounded-full glass-subtle text-xs font-medium text-slate-700 hover:bg-white/60">
                            Reset
                        </a>
                    @endif
                </div>
            </div>

            <div class="pt-2 border-t border-white/50 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                <span>{{ $transaksis->count() }} transaksi ({{ $jumlahProses }} proses, {{ $jumlahSelesai }} selesai)</span>
                @if($isAdmin)
                    <span class="font-semibold text-[#1C1C1E]">
                        Total Omzet: <span class="text-emerald-700 tabular-nums">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</span>
                    </span>
                @endif
            </div>
        </form>

        @if($isAdmin)
            <div class="hidden print:block border-b border-slate-300 pb-3 text-sm">
                <p class="font-bold">Laporan Keuangan Laundry</p>
                <p class="text-xs text-slate-600">Total Transaksi: {{ $transaksis->count() }} | Total Omzet: Rp {{ number_format($totalOmzet, 0, ',', '.') }}</p>
            </div>
        @endif

        <div class="glass-panel rounded-[22px] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-white/30 text-[11px] font-semibold uppercase tracking-wider text-slate-600 border-b border-white/50">
                        <tr>
                            <th class="px-5 py-3">Pelanggan</th>
                            <th class="px-5 py-3">Jenis Layanan (Relasi)</th>
                            <th class="px-5 py-3">Berat</th>
                            <th class="px-5 py-3">Total Harga</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right print:hidden">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/50">
                        @forelse($transaksis as $trx)
                            <tr class="hover:bg-white/30 transition-colors">
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-[#1C1C1E]">{{ $trx->nama_pelanggan }}</p>
                                    <p class="text-xs text-slate-600 tabular-nums">{{ $trx->no_hp }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="font-medium text-[#1C1C1E]">{{ $trx->layanan->nama_layanan }}</span>
                                    <span class="block text-xs text-slate-500 tabular-nums">
                                        Rp {{ number_format($trx->layanan->harga_per_kg, 0, ',', '.') }}/kg &bull; {{ $trx->layanan->estimasi_waktu }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 tabular-nums text-slate-700">
                                    {{ rtrim(rtrim(number_format($trx->berat_kg, 2, ',', '.'), '0'), ',') }} kg
                                </td>
                                <td class="px-5 py-3.5 font-semibold text-[#1C1C1E] tabular-nums">
                                    Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $trx->status_pengerjaan === 'Proses' ? 'bg-amber-500/15 border border-amber-400/25 text-amber-800' : 'bg-emerald-500/15 border border-emerald-400/25 text-emerald-800' }}">
                                        {{ $trx->status_pengerjaan }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2 print:hidden">
                                    @if($trx->status_pengerjaan === 'Proses')
                                        <form action="{{ route('transaksi.selesai', $trx) }}" method="POST" class="inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="px-3.5 py-1 {{ $isAdmin ? 'bg-emerald-600/90 hover:bg-emerald-600' : 'bg-teal-600/90 hover:bg-teal-600' }} text-white rounded-full text-xs font-semibold transition-colors">
                                                Selesaikan
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('transaksi.destroy', $trx) }}" method="POST" class="inline" onsubmit="return confirm('Hapus transaksi ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-xs text-slate-500">
                                    Belum ada data transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
