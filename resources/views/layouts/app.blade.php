@php
    $isAdmin = (auth()->user()->role ?? 'kasir') === 'admin';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Laundry — {{ $isAdmin ? 'Admin' : 'Kasir' }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-[#1C1C1E] min-h-screen relative overflow-x-hidden {{ $isAdmin ? 'bg-gradient-to-br from-slate-200 via-sky-100 to-indigo-200' : 'bg-gradient-to-br from-teal-100 via-cyan-100 to-sky-200' }}">
        <!-- Ambient Mesh Orbs for Full Glassmorphism -->
        <div class="fixed inset-0 pointer-events-none overflow-hidden print:hidden">
            @if($isAdmin)
                <div class="absolute -top-24 right-10 w-96 h-96 rounded-full bg-sky-400/30 blur-3xl"></div>
                <div class="absolute top-1/2 left-1/4 w-96 h-96 rounded-full bg-indigo-400/25 blur-3xl"></div>
                <div class="absolute -bottom-24 right-1/3 w-80 h-80 rounded-full bg-blue-300/30 blur-3xl"></div>
            @else
                <div class="absolute -top-24 right-16 w-96 h-96 rounded-full bg-teal-400/30 blur-3xl"></div>
                <div class="absolute top-1/2 -left-16 w-80 h-80 rounded-full bg-cyan-400/25 blur-3xl"></div>
                <div class="absolute -bottom-24 right-1/4 w-96 h-96 rounded-full bg-sky-400/30 blur-3xl"></div>
            @endif
        </div>

        @if($isAdmin)
            {{-- ADMIN SHELL: Dark Frosted Glass Sidebar + Frosted Light Header --}}
            <div x-data="{ sidebarOpen: false }" class="relative z-10 min-h-screen flex">
                @include('layouts.navigation')

                <div class="flex-1 flex flex-col min-w-0 lg:pl-60 print:pl-0">
                    <header class="sticky top-0 z-20 bg-white/45 backdrop-blur-2xl border-b border-white/60 shadow-[0_2px_16px_rgba(15,23,42,0.04)] print:hidden">
                        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-14 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <button
                                    type="button"
                                    @click="sidebarOpen = true"
                                    class="lg:hidden p-1.5 rounded-xl text-slate-700 hover:bg-white/50"
                                    aria-label="Menu"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                                </button>
                                <div class="min-w-0 truncate">
                                    @isset($header)
                                        {{ $header }}
                                    @endisset
                                </div>
                            </div>

                            <div class="flex items-center gap-3 shrink-0">
                                <span class="px-2.5 py-0.5 rounded-full bg-[#007AFF]/15 border border-[#007AFF]/20 text-[#007AFF] text-[11px] font-semibold">Admin</span>
                                <x-dropdown align="right" width="48" contentClasses="py-1 bg-white/85 backdrop-blur-2xl border border-white/70">
                                    <x-slot name="trigger">
                                        <button class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-700 hover:text-[#1C1C1E]">
                                            <span class="hidden sm:inline">{{ Auth::user()->name }}</span>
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
                        </div>
                    </header>

                    <main class="flex-1">
                        {{ $slot }}
                    </main>
                </div>
            </div>
        @else
            {{-- KASIR SHELL: Light Frosted Glass Topbar Workspace --}}
            <div class="relative z-10 min-h-screen flex flex-col">
                @include('layouts.navigation')

                @isset($header)
                    <header class="bg-white/35 backdrop-blur-xl border-b border-white/55 print:hidden">
                        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-3.5 flex items-center justify-between gap-4">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        @endif
    </body>
</html>
