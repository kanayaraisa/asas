@php
    $isAdmin = (auth()->user()->role ?? 'kasir') === 'admin';
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4 w-full">
            <h2 class="font-semibold text-base sm:text-lg text-[#1C1C1E] tracking-tight">
                {{ $isAdmin ? 'Data Layanan' : 'Daftar Tarif Layanan' }}
            </h2>
            @if($isAdmin)
                <a href="{{ route('layanan.create') }}" class="px-4 py-1.5 bg-[#007AFF]/90 backdrop-blur-md text-white text-xs sm:text-sm font-semibold rounded-full shadow-sm hover:bg-[#007AFF] transition-colors">
                    + Tambah Layanan
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-6 sm:py-8 {{ $isAdmin ? 'max-w-6xl' : 'max-w-5xl' }} mx-auto px-4 sm:px-6 space-y-4">
        @if(session('success'))
            <div class="p-3.5 rounded-2xl bg-emerald-500/15 backdrop-blur-xl border border-emerald-400/30 text-emerald-900 text-sm">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="p-3.5 rounded-2xl bg-rose-500/15 backdrop-blur-xl border border-rose-400/30 text-rose-900 text-sm">{{ session('error') }}</div>
        @endif

        @unless($isAdmin)
            <div class="p-3.5 rounded-2xl bg-teal-500/15 backdrop-blur-xl border border-teal-400/30 text-teal-900 text-xs font-medium">
                Daftar tarif layanan resmi (hanya lihat). Perubahan harga dan paket hanya dapat dilakukan oleh Admin.
            </div>
        @endunless

        <div class="glass-panel rounded-[22px] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-white/30 text-[11px] font-semibold uppercase tracking-wider text-slate-600 border-b border-white/50">
                        <tr>
                            <th class="px-5 py-3 w-12">No</th>
                            <th class="px-5 py-3">Nama Layanan</th>
                            <th class="px-5 py-3">Harga / Kg</th>
                            <th class="px-5 py-3">Estimasi Waktu</th>
                            @if($isAdmin)
                                <th class="px-5 py-3">Dipakai</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/50">
                        @forelse($layanans as $i => $layanan)
                            <tr class="hover:bg-white/30 transition-colors">
                                <td class="px-5 py-3.5 text-slate-500 tabular-nums">{{ $i + 1 }}</td>
                                <td class="px-5 py-3.5 font-semibold text-[#1C1C1E]">{{ $layanan->nama_layanan }}</td>
                                <td class="px-5 py-3.5 font-medium text-[#1C1C1E] tabular-nums">Rp {{ number_format($layanan->harga_per_kg, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $layanan->estimasi_waktu }}</td>
                                @if($isAdmin)
                                    <td class="px-5 py-3.5 text-xs text-slate-600 tabular-nums">{{ $layanan->transaksis_count }} transaksi</td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-3">
                                        <a href="{{ route('layanan.edit', $layanan) }}" class="text-xs font-semibold text-[#007AFF] hover:underline">
                                            Ubah
                                        </a>
                                        <form action="{{ route('layanan.destroy', $layanan) }}" method="POST" class="inline" onsubmit="return confirm('Hapus layanan {{ $layanan->nama_layanan }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isAdmin ? 6 : 4 }}" class="px-5 py-8 text-center text-xs text-slate-500">
                                    Belum ada data layanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
