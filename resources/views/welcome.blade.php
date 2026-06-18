<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'GlowWash') }}</title>
        <script src="https://kit.fontawesome.com/02b1edd5b5.js" crossorigin="anonymous"></script>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:300,400,500,600,700,800" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            
            @keyframes float {
                0%, 100% { transform: translateY(0px) rotate(0deg); }
                50% { transform: translateY(-20px) rotate(2deg); }
            }
            @keyframes pulse-glow {
                0%, 100% { opacity: 0.3; transform: scale(1); }
                50% { opacity: 0.6; transform: scale(1.05); }
            }
            @keyframes slide-up {
                from { opacity: 0; transform: translateY(30px); }
                to { opacity: 1; transform: translateY(0); }
            }

            .animate-pulse-glow { animation: pulse-glow 6s ease-in-out infinite; }
            .animate-slide-up { animation: slide-up 0.8s ease-out forwards; }
            .delay-100 { animation-delay: 0.1s; }
            .delay-200 { animation-delay: 0.2s; }
            .delay-300 { animation-delay: 0.3s; }

            .btn-primary {
                background: linear-gradient(135deg, #AC342C 0%, #7C5F45 100%);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .btn-primary:hover {
                background: linear-gradient(135deg, #952c25 0%, #69503a 100%);
                transform: translateY(-2px);
                box-shadow: 0 12px 32px rgba(172, 52, 44, 0.35);
            }
        </style>
    </head>
    <body class="min-h-screen bg-gradient-to-br from-[#DFCAB5] via-[#F5EDE3] to-[#C6A676]/35 text-[#3E2F2E] antialiased p-4 flex flex-col justify-between">
        
        {{-- Main Glassmorphism Container --}}
        <div class="w-full flex-1 flex flex-col relative overflow-hidden rounded-[2.5rem] bg-white/30 backdrop-blur-3xl border border-white/60 shadow-xl">
            
            {{-- Ambient Decorative Background Glows --}}
            <div class="absolute inset-0 pointer-events-none overflow-hidden rounded-[2.5rem]">
                <div class="absolute top-10 left-10 w-96 h-96 bg-[#AC342C]/10 blur-[120px] rounded-full animate-pulse-glow"></div>
                <div class="absolute bottom-10 right-10 w-[500px] h-[500px] bg-[#C6A676]/15 blur-[140px] rounded-full animate-pulse-glow" style="animation-delay: 3s;"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-white/40 blur-[100px] rounded-full"></div>
            </div>

            {{-- Header Navigation --}}
            <header class="w-full px-8 flex items-center justify-between z-20 animate-slide-up">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('img/real.svg') }}" alt="Logo" class="object-contain" style="width: 120px; height: 120px;"> 
                </div>

                @if (Route::has('login'))
                    <nav class="flex items-center gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-primary px-6 py-2.5 rounded-full text-white font-bold text-sm shadow-md">
                                Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-primary px-6 py-2.5 rounded-full text-white font-bold text-sm shadow-md">
                                Masuk
                            </a>
                        @endauth
                    </nav>
                @endif
            </header>

            {{-- Hero Section --}}
            <main class="flex-1 flex flex-col items-center justify-center text-center px-6 z-10 relative">
                <div class="animate-slide-up delay-100 max-w-4xl mx-auto space-y-8 py-12">

                    <h1 class="text-5xl md:text-6xl font-black text-[#3E2F2E] tracking-tight leading-tight">
                        Solusi Kasir Laundry
                        <span class="block text-[#AC342C]">Profesional dan Terpercaya.</span>
                    </h1>
                    
                    <p class="text-lg md:text-lg text-[#7C5F45] font-medium max-w-2xl mx-auto leading-relaxed">
                        Otomatiskan layanan pelanggan, kelola transaksi dengan cepat, dan pantau status cucian dalam satu aplikasi yang dirancang untuk kebutuhan usaha laundry modern.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center pt-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="w-full sm:w-auto btn-primary px-8 py-4 rounded-2xl text-white font-bold text-base shadow-lg shadow-[#AC342C]/20 flex items-center justify-center gap-2">
                                <img src="{{ asset('img/real.svg') }}" alt="Logo" class="w-5 h-5 object-contain invert opacity-90"> Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="w-full sm:w-auto btn-primary px-8 py-4 rounded-2xl text-white font-bold text-base shadow-lg shadow-[#AC342C]/20 flex items-center justify-center gap-2">
                                Masuk ke Sistem
                            </a>
                        @endauth
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>