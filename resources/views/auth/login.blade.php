<x-guest-layout>
    <div x-data="{ showPassword: false }">
        <div class="mb-6 text-center">
            <h1 class="text-lg font-bold tracking-tight text-[#1C1C1E]">Masuk ke Laundry</h1>
            <p class="text-xs text-slate-600 mt-1">Masukkan email dan password akun Anda.</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <x-input-label for="email" value="Email" class="text-xs font-medium text-slate-600 ps-1" />
                <input
                    id="email"
                    class="mt-1 block w-full rounded-xl glass-input text-sm py-2.5 px-3.5"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="nama@email.com"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
            </div>

            <div>
                <div class="flex items-center justify-between px-1">
                    <x-input-label for="password" value="Password" class="text-xs font-medium text-slate-600" />
                    @if (Route::has('password.request'))
                        <a class="text-[11px] font-medium text-[#007AFF] hover:underline" href="{{ route('password.request') }}">
                            Lupa password?
                        </a>
                    @endif
                </div>
                <div class="relative mt-1">
                    <input
                        id="password"
                        class="block w-full rounded-xl glass-input text-sm py-2.5 pl-3.5 pr-10"
                        :type="showPassword ? 'text' : 'password'"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                    />
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-500 hover:text-slate-700"
                        aria-label="Tampilkan password"
                    >
                        <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                        <svg x-show="showPassword" style="display: none;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>

            <div class="flex items-center justify-between pt-0.5 px-1">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" type="checkbox" class="rounded-md border-white/70 bg-white/60 text-[#007AFF] focus:ring-[#007AFF]/30" name="remember">
                    <span class="ms-2 text-xs text-slate-600">Ingat saya</span>
                </label>
                <a href="{{ url('/') }}" class="text-xs font-medium text-slate-600 hover:text-[#1C1C1E]">Beranda</a>
            </div>

            <button
                type="submit"
                class="w-full py-2.5 px-4 rounded-xl bg-[#007AFF]/90 hover:bg-[#007AFF] backdrop-blur-md text-white text-sm font-semibold shadow-sm transition-all"
            >
                Masuk
            </button>

            @if (Route::has('register'))
                <p class="pt-1 text-center text-xs text-slate-600">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-[#007AFF] hover:underline">Daftar</a>
                </p>
            @endif
        </form>
    </div>
</x-guest-layout>
