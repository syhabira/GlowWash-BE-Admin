<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'GlowWash') }} - Login</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:300,400,500,600,700,800" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }

            @keyframes float {
                0%, 100% { transform: translateY(0px) rotate(0deg); }
                50% { transform: translateY(-20px) rotate(2deg); }
            }
            @keyframes float-slow {
                0%, 100% { transform: translateY(0px) rotate(0deg); }
                50% { transform: translateY(-12px) rotate(-1deg); }
            }
            @keyframes pulse-glow {
                0%, 100% { opacity: 0.4; transform: scale(1); }
                50% { opacity: 0.7; transform: scale(1.05); }
            }
            @keyframes slide-up {
                from { opacity: 0; transform: translateY(30px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes fade-in {
                from { opacity: 0; }
                to { opacity: 1; }
            }

            .animate-float { animation: float 6s ease-in-out infinite; }
            .animate-float-slow { animation: float-slow 8s ease-in-out infinite; }
            .animate-pulse-glow { animation: pulse-glow 4s ease-in-out infinite; }
            .animate-slide-up { animation: slide-up 0.8s ease-out forwards; }
            .animate-fade-in { animation: fade-in 0.6s ease-out forwards; }

            .delay-100 { animation-delay: 0.1s; }
            .delay-200 { animation-delay: 0.2s; }
            .delay-300 { animation-delay: 0.3s; }
            .delay-400 { animation-delay: 0.4s; }

            .glass-card {
                background: rgba(255, 255, 255, 0.7);
                backdrop-filter: blur(24px);
                -webkit-backdrop-filter: blur(24px);
            }

            .input-field {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .input-field:focus {
                box-shadow: 0 0 0 3px rgba(172, 52, 44, 0.15), 0 4px 12px rgba(172, 52, 44, 0.1);
                border-color: #AC342C;
            }

            .btn-primary {
                background: linear-gradient(135deg, #AC342C 0%, #7C5F45 100%);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .btn-primary:hover {
                background: linear-gradient(135deg, #952c25 0%, #69503a 100%);
                transform: translateY(-2px);
                box-shadow: 0 12px 32px rgba(172, 52, 44, 0.35);
            }
            .btn-primary:active {
                transform: translateY(0);
            }
        </style>
    </head>
    <body class="min-h-screen bg-gradient-to-br from-[#DFCAB5] via-[#F5EDE3] to-[#C6A676]/35 text-[#3E2F2E] antialiased p-4">
        <div class="min-h-full h-[calc(100vh-32px)] flex items-center justify-center relative overflow-hidden rounded-[2.5rem] bg-white/30 backdrop-blur-3xl border border-white/60 shadow-xl">
            {{-- Decorative blurred orbs --}}
            <div class="absolute inset-0 pointer-events-none overflow-hidden rounded-[2.5rem]">
                <div class="absolute -top-20 -right-20 w-96 h-96 bg-guava-red/20 blur-[120px] rounded-full animate-pulse-glow"></div>
                <div class="absolute -bottom-32 -left-32 w-[500px] h-[500px] bg-guava-leaf/20 blur-[140px] rounded-full animate-pulse-glow" style="animation-delay: 2s;"></div>
                <div class="absolute top-1/3 left-1/4 w-48 h-48 bg-guava-dominant/20 blur-[80px] rounded-full animate-float-slow"></div>
            </div>

            <div class="relative w-full max-w-5xl grid gap-8 lg:grid-cols-5 items-center z-10 px-6 sm:px-10">
                {{-- Left Panel: Branding --}}
                <div class="lg:col-span-2 space-y-8 lg:pr-4 animate-slide-up hidden lg:block">
                    {{-- Logo --}}
                    <div class="flex items-center gap-3">
                        <div class="rounded-full flex items-center justify-center h-14 w-14">
                             <img src="{{ asset('img/real.svg') }}" alt="Logo" class="object-contain" ">
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-slate-800">Glow & Wash</h2>
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest">Laundry System</p>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-[0.35em] text-guava-pinkdark font-bold mb-3">Admin Panel</p>
                        <h1 class="text-4xl font-extrabold text-slate-800 leading-tight">
                            Kelola Bisnis Laundry<br>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-guava-pinkdark to-guava-pinklight">Lebih Mudah.</span>
                        </h1>
                        <p class="mt-4 text-sm font-medium text-slate-600 leading-relaxed max-w-sm">
                            Pantau transaksi, kelola pelanggan, dan lacak status laundry secara real-time dari satu dashboard modern yang terintegrasi.
                        </p>
                    </div>

                    {{-- Feature pills --}}
                    <div class="flex flex-wrap gap-2 pt-2">
                        <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white text-guava-pinkdark text-xs font-bold border border-white shadow-sm hover:-translate-y-1 transition-transform">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Real-time Status
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white text-guava-green text-xs font-bold border border-white shadow-sm hover:-translate-y-1 transition-transform">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            Multi Payment
                        </span>
                    </div>
                </div>

                {{-- Right Panel: Login Card --}}
                <div class="lg:col-span-3 animate-slide-up delay-200 lg:pl-10" style="opacity: 0;">
                    <div class="glass-card rounded-[2.5rem] px-8 sm:px-12 py-12 shadow-[0_20px_60px_rgba(0,0,0,0.05)] border border-white">
                        {{-- Mobile logo --}}
                        <div class="lg:hidden flex items-center justify-center gap-3 mb-10">
                            <div class="w-12 h-12 rounded-full bg-guava-pinkdark flex items-center justify-center shadow-lg shadow-guava-pinkdark/25 border-2 border-white">
                                <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 6l3 18h12l3-18"/><path d="M6 6V4a2 2 0 012-2h8a2 2 0 012 2v2"/>
                                    <circle cx="12" cy="14" r="4"/><path d="M12 10v8M8 14h8"/>
                                </svg>
                            </div>
                            <span class="text-xl font-extrabold text-slate-800 tracking-tight">GlowWash</span>
                        </div>

                        <div class="text-center lg:text-left mb-8">
                            <h2 class="text-3xl font-bold text-slate-800 tracking-tight">Masuk ke Akun</h2>
                            <p class="mt-2 text-sm font-medium text-slate-500">Masukkan email dan password untuk mengakses dashboard.</p>
                        </div>

                        @if (session('status'))
                            <div class="mb-6 flex items-center gap-2 rounded-2xl bg-guava-green/20 border border-guava-green/30 px-4 py-3 text-sm font-semibold text-emerald-800">
                                <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ session('status') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}" class="space-y-6">
                            @csrf

                            <div>
                                <label for="email" class="block text-sm font-bold text-slate-700 mb-2">Alamat Email</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        value="{{ old('email') }}"
                                        required
                                        autofocus
                                        autocomplete="username"
                                        placeholder="nama@email.com"
                                        class="input-field w-full rounded-2xl border-none bg-white/60 shadow-sm pl-11 pr-4 py-3.5 text-sm font-medium text-slate-800 placeholder-slate-400 focus:bg-white"
                                    >
                                </div>
                                @error('email')
                                    <p class="mt-2 text-xs font-bold text-rose-500 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="password" class="block text-sm font-bold text-slate-700 mb-2">Password</label>
                                <div class="relative" x-data="{ showPassword: false }">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                        </svg>
                                    </div>
                                    <input
                                        id="password"
                                        name="password"
                                        :type="showPassword ? 'text' : 'password'"
                                        required
                                        autocomplete="current-password"
                                        placeholder="••••••••"
                                        class="input-field w-full rounded-2xl border-none bg-white/60 shadow-sm pl-11 pr-12 py-3.5 text-sm font-medium text-slate-800 placeholder-slate-400 focus:bg-white"
                                    >
                                    <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-guava-pinkdark transition">
                                        <svg x-show="!showPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                        </svg>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="mt-2 text-xs font-bold text-rose-500 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="flex items-center justify-between text-sm pt-2">
                                <label for="remember_me" class="inline-flex items-center gap-2.5 cursor-pointer group">
                                    <input id="remember_me" type="checkbox" name="remember" class="h-4.5 w-4.5 rounded border-slate-300 text-guava-pinkdark focus:ring-guava-pinkdark/30 transition shadow-sm">
                                    <span class="font-bold text-slate-600 group-hover:text-slate-800 transition">Ingat saya</span>
                                </label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="font-bold text-guava-pinkdark hover:text-guava-pinklight transition">
                                        Lupa password?
                                    </a>
                                @endif
                            </div>

                            <button type="submit" class="btn-primary w-full flex items-center justify-center gap-2 rounded-2xl text-white font-bold py-4 text-base mt-4">
                                Masuk ke Dashboard
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </form>
                    </div>

    
                </div>
            </div>
        </div>
    </body>
</html>
