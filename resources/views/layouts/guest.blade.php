<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Laundry</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-[#1C1C1E] antialiased min-h-screen flex flex-col justify-center items-center px-4 py-10 relative overflow-x-hidden bg-gradient-to-br from-sky-200 via-indigo-100 to-teal-200">
        <!-- Ambient Mesh Orbs for Full Glassmorphism -->
        <div class="fixed inset-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-24 -left-16 w-96 h-96 rounded-full bg-sky-400/35 blur-3xl"></div>
            <div class="absolute top-1/3 -right-20 w-80 h-80 rounded-full bg-indigo-400/30 blur-3xl"></div>
            <div class="absolute -bottom-24 left-1/3 w-96 h-96 rounded-full bg-teal-400/30 blur-3xl"></div>
        </div>

        <div class="relative z-10 w-full max-w-sm">
            <div class="flex flex-col items-center text-center mb-6">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5">
                    <x-application-logo class="w-10 h-10 shadow-md" />
                    <span class="text-xl font-bold tracking-tight text-[#1C1C1E]">Laundry</span>
                </a>
            </div>

            <div class="glass-panel rounded-[28px] p-6 sm:p-7">
                {{ $slot }}
            </div>

            <p class="mt-6 text-center text-xs text-slate-600/80">
                &copy; {{ date('Y') }} Laundry
            </p>
        </div>
    </body>
</html>
