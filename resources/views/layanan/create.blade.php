<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('layanan.index') }}" class="text-slate-500 hover:text-[#1C1C1E]">Data Layanan</a>
            <span class="text-slate-400">/</span>
            <h2 class="font-semibold text-[#1C1C1E]">Tambah Layanan</h2>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8 max-w-lg mx-auto px-4 sm:px-6">
        <form action="{{ route('layanan.store') }}" method="POST" class="glass-panel p-6 rounded-[24px] space-y-4">
            @csrf

            <div>
                <label for="nama_layanan" class="block text-xs font-medium text-slate-600 ps-1">Nama Layanan</label>
                <input
                    id="nama_layanan"
                    type="text"
                    name="nama_layanan"
                    value="{{ old('nama_layanan') }}"
                    required
                    placeholder="Reguler / Ekspres / Superkilat"
                    class="mt-1 w-full rounded-xl glass-input text-sm"
                >
                @error('nama_layanan')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="harga_per_kg" class="block text-xs font-medium text-slate-600 ps-1">Harga per Kg (Rp)</label>
                <input
                    id="harga_per_kg"
                    type="number"
                    name="harga_per_kg"
                    value="{{ old('harga_per_kg') }}"
                    min="1000"
                    required
                    placeholder="7000"
                    class="mt-1 w-full rounded-xl glass-input text-sm tabular-nums"
                >
                @error('harga_per_kg')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="estimasi_waktu" class="block text-xs font-medium text-slate-600 ps-1">Estimasi Waktu</label>
                <input
                    id="estimasi_waktu"
                    type="text"
                    name="estimasi_waktu"
                    value="{{ old('estimasi_waktu') }}"
                    required
                    placeholder="3-4 hari"
                    class="mt-1 w-full rounded-xl glass-input text-sm"
                >
                @error('estimasi_waktu')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2 flex items-center justify-end gap-2">
                <a href="{{ route('layanan.index') }}" class="px-4 py-2 rounded-full glass-subtle text-xs font-semibold text-slate-700 hover:bg-white/60">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 rounded-full bg-[#007AFF]/90 text-white text-xs font-semibold shadow-sm hover:bg-[#007AFF]">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
