<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Laundry</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-[#1C1C1E] antialiased min-h-screen flex flex-col relative overflow-x-hidden bg-gradient-to-br from-sky-200 via-indigo-100 to-teal-200">
        <!-- Ambient Mesh Orbs -->
        <div class="fixed inset-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-24 left-10 w-96 h-96 rounded-full bg-sky-400/35 blur-3xl"></div>
            <div class="absolute top-1/3 right-10 w-80 h-80 rounded-full bg-indigo-400/25 blur-3xl"></div>
            <div class="absolute -bottom-24 left-1/2 w-96 h-96 rounded-full bg-teal-400/30 blur-3xl"></div>
        </div>

        <header class="sticky top-0 z-20 bg-white/45 backdrop-blur-2xl border-b border-white/60 shadow-[0_1px_12px_rgba(0,0,0,0.03)]">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 h-14 flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                    <x-application-logo class="w-8 h-8 shadow-sm" />
                    <span class="font-bold text-[#1C1C1E] tracking-tight">Laundry</span>
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-1.5 rounded-full bg-[#007AFF]/90 text-white text-xs font-semibold hover:bg-[#007AFF] transition-colors">
                        Dashboard
                    </a>
                @else
                    <div class="flex items-center gap-2">
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-full glass-subtle text-[#1C1C1E] text-xs font-semibold hover:bg-white/60 transition-colors">
                                Daftar
                            </a>
                        @endif
                        <a href="{{ route('login') }}" class="px-4 py-1.5 rounded-full bg-[#007AFF]/90 text-white text-xs font-semibold hover:bg-[#007AFF] transition-colors">
                            Masuk
                        </a>
                    </div>
                @endauth
            </div>
        </header>

        <main class="relative z-10 flex-1 max-w-4xl w-full mx-auto px-4 sm:px-6 py-12 sm:py-16 space-y-10">
            <div class="space-y-4 max-w-xl">
                <h1 class="text-2xl sm:text-3xl font-bold text-[#1C1C1E] tracking-tight">
                    Sistem Informasi Manajemen Laundry
                </h1>
                <p class="text-sm sm:text-base text-slate-700/90 leading-relaxed">
                    Kelola layanan cuci, pencatatan transaksi pelanggan, status pengerjaan, dan laporan keuangan dalam satu tampilan yang bersih.
                </p>
                <div class="pt-1">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#007AFF]/90 text-white text-sm font-semibold shadow-sm hover:bg-[#007AFF] transition-colors">
                            Buka Dashboard &rarr;
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#007AFF]/90 text-white text-sm font-semibold shadow-sm hover:bg-[#007AFF] transition-colors">
                            Login Admin / Kasir &rarr;
                        </a>
                    @endauth
                </div>
            </div>

            @php
                $displayLayanans = $layanans->isNotEmpty() ? $layanans : collect([
                    (object) ['nama_layanan' => 'Reguler', 'harga_per_kg' => 7000, 'estimasi_waktu' => '3-4 hari'],
                    (object) ['nama_layanan' => 'Ekspres', 'harga_per_kg' => 12000, 'estimasi_waktu' => '1-2 hari'],
                    (object) ['nama_layanan' => 'Superkilat', 'harga_per_kg' => 25000, 'estimasi_waktu' => '5 jam selesai'],
                ]);
            @endphp

            <div class="glass-panel rounded-[24px] overflow-hidden">
                <div class="px-5 py-3.5 border-b border-white/50 bg-white/30">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-600">Daftar Tarif Layanan</h2>
                </div>
                <div class="divide-y divide-white/50">
                    @foreach($displayLayanans as $item)
                        <div class="px-5 py-3.5 flex items-center justify-between gap-4 text-sm">
                            <div>
                                <p class="font-semibold text-[#1C1C1E]">{{ $item->nama_layanan }}</p>
                                <p class="text-xs text-slate-600">{{ $item->estimasi_waktu }}</p>
                            </div>
                            <p class="font-bold text-[#007AFF] tabular-nums">
                                Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }}<span class="text-xs font-normal text-slate-600">/kg</span>
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </main>

        <footer class="relative z-10 py-5 text-center text-xs text-slate-600/80">
            &copy; {{ date('Y') }} Laundry
        </footer>
    </body>
</html>
