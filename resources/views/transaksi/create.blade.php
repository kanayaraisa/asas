@php
    $isAdmin = (auth()->user()->role ?? 'kasir') === 'admin';
    $layananJson = $layanans->mapWithKeys(fn ($l) => [
        $l->id => [
            'harga' => (int) $l->harga_per_kg,
            'estimasi' => $l->estimasi_waktu,
        ]
    ]);
    $defaultLayananId = old('layanan_id', $layanans->first()?->id);
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('transaksi.index') }}" class="text-slate-500 hover:text-[#1C1C1E]">Rekap Transaksi</a>
            <span class="text-slate-400">/</span>
            <h2 class="font-semibold text-[#1C1C1E]">Catat Transaksi Baru</h2>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8 max-w-lg mx-auto px-4 sm:px-6" x-data="{
        layananId: @js((string) $defaultLayananId),
        berat: @js((float) old('berat_kg', 1)),
        layanans: @js($layananJson),
        get totalHarga() {
            const harga = this.layanans[this.layananId]?.harga || 0;
            return Math.round(parseFloat(this.berat || 0) * harga);
        },
        formatRupiah(num) {
            return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
        }
    }">
        <form action="{{ route('transaksi.store') }}" method="POST" class="glass-panel p-6 rounded-[24px] space-y-4">
            @csrf

            <div>
                <label for="nama_pelanggan" class="block text-xs font-medium text-slate-600 ps-1">Nama Pelanggan</label>
                <input
                    id="nama_pelanggan"
                    type="text"
                    name="nama_pelanggan"
                    value="{{ old('nama_pelanggan') }}"
                    required
                    placeholder="Contoh: Budi Santoso"
                    class="mt-1 w-full rounded-xl glass-input text-sm"
                >
                @error('nama_pelanggan')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="no_hp" class="block text-xs font-medium text-slate-600 ps-1">No. HP</label>
                <input
                    id="no_hp"
                    type="text"
                    name="no_hp"
                    value="{{ old('no_hp') }}"
                    required
                    placeholder="081234567890"
                    class="mt-1 w-full rounded-xl glass-input text-sm tabular-nums"
                >
                @error('no_hp')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="layanan_id" class="block text-xs font-medium text-slate-600 ps-1">Jenis Layanan</label>
                <select
                    id="layanan_id"
                    name="layanan_id"
                    x-model="layananId"
                    required
                    class="mt-1 w-full rounded-xl glass-input text-sm"
                >
                    @foreach($layanans as $layanan)
                        <option value="{{ $layanan->id }}">
                            {{ $layanan->nama_layanan }} — Rp {{ number_format($layanan->harga_per_kg, 0, ',', '.') }}/kg ({{ $layanan->estimasi_waktu }})
                        </option>
                    @endforeach
                </select>
                @error('layanan_id')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="berat_kg" class="block text-xs font-medium text-slate-600 ps-1">Berat (Kg)</label>
                <input
                    id="berat_kg"
                    type="number"
                    name="berat_kg"
                    x-model="berat"
                    step="0.5"
                    min="0.5"
                    required
                    class="mt-1 w-full rounded-xl glass-input text-sm tabular-nums"
                >
                @error('berat_kg')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="p-3.5 rounded-2xl glass-subtle flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-600">Total Harga</span>
                <span id="preview_total" class="text-base font-bold text-[#1C1C1E] tabular-nums" x-text="formatRupiah(totalHarga)">Rp 0</span>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2">
                <a href="{{ route('transaksi.index') }}" class="px-4 py-2 rounded-full glass-subtle text-xs font-semibold text-slate-700 hover:bg-white/60">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 rounded-full {{ $isAdmin ? 'bg-[#007AFF]/90 hover:bg-[#007AFF]' : 'bg-teal-600/90 hover:bg-teal-600' }} text-white text-xs font-semibold shadow-sm transition-colors">
                    Simpan Transaksi
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
