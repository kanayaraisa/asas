@php
    $isAdmin = (auth()->user()->role ?? 'kasir') === 'admin';
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4 w-full">
            <h2 class="font-semibold text-base sm:text-lg text-[#1C1C1E] tracking-tight">
                {{ $isAdmin ? 'Dashboard Admin' : 'Dashboard Kasir' }}
            </h2>
            @unless($isAdmin)
                <a href="{{ route('transaksi.create') }}" class="px-4 py-1.5 rounded-full bg-teal-600/90 backdrop-blur-md text-white text-xs sm:text-sm font-semibold shadow-sm hover:bg-teal-600 transition-colors">
                    + Transaksi Baru
                </a>
            @endunless
        </div>
    </x-slot>

    <div class="py-6 sm:py-8 {{ $isAdmin ? 'max-w-6xl' : 'max-w-5xl' }} mx-auto px-4 sm:px-6 space-y-6">
        @if(session('success'))
            <div class="p-3.5 rounded-2xl bg-emerald-500/15 backdrop-blur-xl border border-emerald-400/30 text-emerald-900 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if($isAdmin)
            {{-- ================= ADMIN DASHBOARD ================= --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h1 class="text-lg font-bold tracking-tight text-[#1C1C1E]">Ringkasan Usaha &amp; Keuangan</h1>
                    <p class="text-xs text-slate-600 mt-0.5">Pantau pendapatan, performa jenis layanan, dan status order.</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('layanan.create') }}" class="px-4 py-2 rounded-full glass-panel text-xs font-semibold text-[#1C1C1E] hover:bg-white/70 transition-colors">
                        + Tambah Layanan
                    </a>
                    <a href="{{ route('transaksi.index') }}" class="px-4 py-2 rounded-full bg-[#007AFF]/90 backdrop-blur-md text-white text-xs font-semibold shadow-sm hover:bg-[#007AFF] transition-colors">
                        Laporan Transaksi
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="glass-panel p-4 sm:p-5 rounded-[22px]">
                    <p class="text-xs font-medium text-slate-600">Total Omzet</p>
                    <p class="mt-1.5 text-xl sm:text-2xl font-bold text-[#1C1C1E] tabular-nums">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                </div>
                <div class="glass-panel p-4 sm:p-5 rounded-[22px]">
                    <p class="text-xs font-medium text-slate-600">Omzet Selesai</p>
                    <p class="mt-1.5 text-xl sm:text-2xl font-bold text-emerald-600 tabular-nums">Rp {{ number_format($pendapatanSelesai, 0, ',', '.') }}</p>
                </div>
                <div class="glass-panel p-4 sm:p-5 rounded-[22px]">
                    <p class="text-xs font-medium text-slate-600">Status Order</p>
                    <p class="mt-1.5 text-xl sm:text-2xl font-bold text-[#1C1C1E] tabular-nums">
                        {{ $jumlahProses }} <span class="text-xs font-semibold text-amber-600">Proses</span>
                        <span class="text-slate-400 font-normal">/</span>
                        {{ $jumlahSelesai }} <span class="text-xs font-semibold text-emerald-600">Selesai</span>
                    </p>
                </div>
                <div class="glass-panel p-4 sm:p-5 rounded-[22px]">
                    <p class="text-xs font-medium text-slate-600">Jenis Layanan</p>
                    <p class="mt-1.5 text-xl sm:text-2xl font-bold text-[#007AFF] tabular-nums">{{ $jumlahLayanan }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-5 glass-panel rounded-[22px] overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-white/50 bg-white/25 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-[#1C1C1E]">Omzet per Layanan</h3>
                        <a href="{{ route('layanan.index') }}" class="text-xs font-semibold text-[#007AFF] hover:underline">Kelola &rarr;</a>
                    </div>
                    <div class="divide-y divide-white/50">
                        @forelse($rekapLayanan as $layanan)
                            <div class="px-5 py-3.5 flex items-center justify-between gap-3 text-sm">
                                <div>
                                    <p class="font-semibold text-[#1C1C1E]">{{ $layanan->nama_layanan }}</p>
                                    <p class="text-xs text-slate-600 tabular-nums">{{ $layanan->transaksis_count }} transaksi &bull; Rp {{ number_format($layanan->harga_per_kg, 0, ',', '.') }}/kg</p>
                                </div>
                                <p class="font-semibold text-[#1C1C1E] tabular-nums">Rp {{ number_format((int) ($layanan->transaksis_sum_total_harga ?? 0), 0, ',', '.') }}</p>
                            </div>
                        @empty
                            <p class="px-5 py-8 text-center text-xs text-slate-500">Belum ada data layanan.</p>
                        @endforelse
                    </div>
                </div>

                <div class="lg:col-span-7 glass-panel rounded-[22px] overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-white/50 bg-white/25 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-[#1C1C1E]">Transaksi Terbaru</h3>
                        <a href="{{ route('transaksi.index') }}" class="text-xs font-semibold text-[#007AFF] hover:underline">Semua &rarr;</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-white/30 text-[11px] font-semibold uppercase tracking-wider text-slate-600 border-b border-white/50">
                                <tr>
                                    <th class="px-5 py-2.5">Pelanggan</th>
                                    <th class="px-5 py-2.5">Layanan</th>
                                    <th class="px-5 py-2.5">Total</th>
                                    <th class="px-5 py-2.5">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/50">
                                @forelse($transaksiTerbaru as $trx)
                                    <tr class="hover:bg-white/30 transition-colors">
                                        <td class="px-5 py-3">
                                            <p class="font-medium text-[#1C1C1E]">{{ $trx->nama_pelanggan }}</p>
                                            <p class="text-xs text-slate-500">{{ $trx->no_hp }}</p>
                                        </td>
                                        <td class="px-5 py-3 text-slate-700">{{ $trx->layanan->nama_layanan }} ({{ rtrim(rtrim(number_format($trx->berat_kg, 2, ',', '.'), '0'), ',') }} kg)</td>
                                        <td class="px-5 py-3 font-semibold text-[#1C1C1E] tabular-nums">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                        <td class="px-5 py-3">
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $trx->status_pengerjaan === 'Proses' ? 'bg-amber-500/15 border border-amber-400/25 text-amber-800' : 'bg-emerald-500/15 border border-emerald-400/25 text-emerald-800' }}">
                                                {{ $trx->status_pengerjaan }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-5 py-8 text-center text-xs text-slate-500">Belum ada transaksi.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @else
            {{-- ================= KASIR DASHBOARD ================= --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h1 class="text-lg font-bold tracking-tight text-[#1C1C1E]">Workspace Kasir</h1>
                    <p class="text-xs text-slate-600 mt-0.5">Catat order pelanggan baru dan selesaikan cucian yang sedang diproses.</p>
                </div>
                <a href="{{ route('layanan.index') }}" class="text-xs font-semibold text-teal-700 hover:underline">
                    Lihat Daftar Tarif Layanan &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="glass-panel p-5 rounded-[22px]">
                    <p class="text-xs font-medium text-slate-600">Antrean Proses</p>
                    <p class="mt-1.5 text-2xl font-bold text-amber-600 tabular-nums">{{ $jumlahProses }}</p>
                </div>
                <div class="glass-panel p-5 rounded-[22px]">
                    <p class="text-xs font-medium text-slate-600">Order Selesai</p>
                    <p class="mt-1.5 text-2xl font-bold text-teal-600 tabular-nums">{{ $jumlahSelesai }}</p>
                </div>
                <a href="{{ route('transaksi.create') }}" class="bg-teal-600/85 backdrop-blur-2xl border border-white/40 ring-1 ring-inset ring-white/30 hover:bg-teal-600 text-white p-5 rounded-[22px] shadow-[0_8px_24px_rgba(13,148,136,0.2)] flex items-center justify-between transition-all">
                    <div>
                        <p class="text-xs text-teal-100 font-medium">Order Baru</p>
                        <p class="mt-1 text-base font-semibold">+ Catat Transaksi</p>
                    </div>
                    <span class="text-xl">&rarr;</span>
                </a>
            </div>

            <div class="glass-panel rounded-[22px] overflow-hidden">
                <div class="px-5 py-3.5 border-b border-white/50 bg-white/25 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-[#1C1C1E]">Antrean Sedang Proses</h3>
                        <p class="text-xs text-slate-600">Klik Selesaikan jika cucian sudah siap diambil pelanggan.</p>
                    </div>
                    <a href="{{ route('transaksi.index') }}" class="text-xs font-semibold text-teal-700 hover:underline">Semua Transaksi &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-white/30 text-[11px] font-semibold uppercase tracking-wider text-slate-600 border-b border-white/50">
                            <tr>
                                <th class="px-5 py-2.5">Pelanggan</th>
                                <th class="px-5 py-2.5">Layanan</th>
                                <th class="px-5 py-2.5">Berat</th>
                                <th class="px-5 py-2.5">Total</th>
                                <th class="px-5 py-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/50">
                            @forelse($antreanProses as $trx)
                                <tr class="hover:bg-white/30 transition-colors">
                                    <td class="px-5 py-3.5">
                                        <p class="font-semibold text-[#1C1C1E]">{{ $trx->nama_pelanggan }}</p>
                                        <p class="text-xs text-slate-600">{{ $trx->no_hp }}</p>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="font-medium text-[#1C1C1E]">{{ $trx->layanan->nama_layanan }}</span>
                                        <span class="block text-xs text-slate-500">{{ $trx->layanan->estimasi_waktu }}</span>
                                    </td>
                                    <td class="px-5 py-3.5 tabular-nums text-slate-700">{{ rtrim(rtrim(number_format($trx->berat_kg, 2, ',', '.'), '0'), ',') }} kg</td>
                                    <td class="px-5 py-3.5 font-semibold text-[#1C1C1E] tabular-nums">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                    <td class="px-5 py-3.5 text-right">
                                        <form action="{{ route('transaksi.selesai', $trx) }}" method="POST" class="inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="px-3.5 py-1.5 rounded-full bg-teal-600/90 backdrop-blur-md text-white text-xs font-semibold hover:bg-teal-600 transition-colors">
                                                Selesaikan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-8 text-center text-xs text-slate-500">
                                        Tidak ada antrean cucian yang sedang diproses.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
