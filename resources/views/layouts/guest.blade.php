<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'GlowWash') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:300,400,500,600,700,800" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            .glass-card {
                background: rgba(255,255,255,0.70);
                backdrop-filter: blur(24px);
                -webkit-backdrop-filter: blur(24px);
            }
            @keyframes pulse-glow {
                0%, 100% { opacity: 0.4; transform: scale(1); }
                50% { opacity: 0.7; transform: scale(1.05); }
            }
            .animate-pulse-glow { animation: pulse-glow 4s ease-in-out infinite; }
        </style>
    </head>
    <body class="min-h-screen bg-gradient-to-br from-[#DFCAB5] via-[#F5EDE3] to-[#C6A676]/35 text-[#3E2F2E] antialiased">

        {{-- Decorative orbs --}}
        <div class="fixed inset-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-20 -right-20 w-96 h-96 bg-[#AC342C]/15 blur-[120px] rounded-full animate-pulse-glow"></div>
            <div class="absolute -bottom-32 -left-32 w-[500px] h-[500px] bg-[#7C5F45]/15 blur-[140px] rounded-full animate-pulse-glow" style="animation-delay:2s;"></div>
        </div>

        <div class="relative min-h-screen flex flex-col items-center justify-center px-4 py-8">
            {{-- Logo --}}
            <a href="/" class="flex items-center gap-3 mb-8 group">
                <div class="w-11 h-11 rounded-full bg-[#AC342C] flex items-center justify-center shadow-lg shadow-[#AC342C]/25 border-2 border-white group-hover:scale-105 transition-transform">
                    <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 1.5a.75.75 0 0 1 .697.474l1.93 4.674 5.046.443a.75.75 0 0 1 .42 1.314l-3.81 3.33 1.127 4.926a.75.75 0 0 1-1.12.814L12 14.471l-4.29 2.504a.75.75 0 0 1-1.12-.814l1.127-4.926-3.81-3.33a.75.75 0 0 1 .42-1.314l5.046-.443 1.93-4.674A.75.75 0 0 1 12 1.5Z"/>
                    </svg>
                </div>
                <span class="text-xl font-extrabold text-slate-800 tracking-tight">GlowWash</span>
            </a>

            {{-- Card --}}
            <div class="w-full max-w-md glass-card rounded-[2rem] px-8 py-10 shadow-[0_20px_60px_rgba(0,0,0,0.06)] border border-white">
                {{ $slot }}
            </div>

            <p class="mt-8 text-xs font-bold text-slate-400 text-center">
                &copy; {{ date('Y') }} GlowWash Admin Panel
            </p>
        </div>
    </body>
</html>
