<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'GlowWash') }} - Dashboard</title>
        <script src="https://kit.fontawesome.com/02b1edd5b5.js" crossorigin="anonymous"></script>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:300,400,500,600,700,800" rel="stylesheet" />

        <!-- Tom Select CSS & JS -->
        <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; color: #3E2F2E; }

            /* Custom scrollbar */
            ::-webkit-scrollbar { width: 6px; }
            ::-webkit-scrollbar-track { background: transparent; }
            ::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 10px; }
            ::-webkit-scrollbar-thumb:hover { background: #9ca3af; }

            @keyframes slide-in {
                from { opacity: 0; transform: translateX(-12px); }
                to { opacity: 1; transform: translateX(0); }
            }
            @keyframes fade-up {
                from { opacity: 0; transform: translateY(12px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-slide-in { animation: slide-in 0.4s ease-out forwards; }
            .animate-fade-up { animation: fade-up 0.5s ease-out forwards; }

            [x-cloak] { display: none !important; }

            /* Tom Select Premium Style Overrides */
            .ts-wrapper .ts-control {
                border-radius: 1rem !important;
                border-color: #e2e8f0 !important;
                padding: 0.875rem 1rem !important;
                background-color: rgba(255, 255, 255, 0.6) !important;
                font-size: 0.875rem !important;
                font-weight: 500 !important;
                color: #3e2f2e !important;
                box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important;
                min-height: 46px;
                display: flex;
                align-items: center;
            }
            .ts-wrapper.focus .ts-control {
                border-color: #7C5F45 !important;
                box-shadow: 0 0 0 2px rgba(124, 95, 69, 0.2) !important;
                outline: none !important;
            }
            .ts-dropdown {
                border-radius: 1rem !important;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
                border-color: #e2e8f0 !important;
                background: rgba(255, 255, 255, 0.95) !important;
                backdrop-filter: blur(8px) !important;
                overflow: hidden !important;
                z-index: 1000 !important;
            }
            .ts-dropdown .option {
                padding: 0.75rem 1rem !important;
                font-size: 0.875rem !important;
            }
            .ts-dropdown .active {
                background-color: rgba(223, 202, 181, 0.4) !important;
                color: #3e2f2e !important;
            }
        </style>
    </head>
    <body class="bg-gradient-to-br from-[#DFCAB5] via-[#ecdfd3] to-[#C6A676]/40 text-guava-dark antialiased h-screen overflow-hidden p-2 sm:p-4">
        {{-- App Container --}}
        <div class="flex h-full w-full rounded-[2rem] sm:rounded-[2.5rem] bg-white/40 backdrop-blur-3xl border border-white/60 shadow-[0_8px_32px_rgba(0,0,0,0.05)] overflow-hidden" x-data="{ sidebarOpen: false }">
            {{-- Sidebar --}}
            @include('layouts.sidebar')

            {{-- Mobile Overlay --}}
            <div x-show="sidebarOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 @click="sidebarOpen = false" class="fixed inset-0 bg-black/20 backdrop-blur-sm z-30 lg:hidden rounded-[2.5rem]" x-cloak></div>

            {{-- Main Content Area --}}
            <div class="flex-1 flex flex-col h-full overflow-hidden">
                {{-- Top Header Bar --}}
                <header class="w-full px-6 lg:px-10 py-6 z-20">
                    <div class="max-w-7xl mx-auto w-full flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            {{-- Mobile hamburger --}}
                            <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 -ml-2 rounded-xl text-slate-600 hover:bg-white/50 transition">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                            </button>
                            <div>
                                @hasSection('page-title')
                                    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">@yield('page-title')</h1>
                                @else
                                    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Dashboard</h1>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            {{-- Profile Dropdown --}}
                            <x-dropdown align="right" width="56">
                                <x-slot name="trigger">
                                    <button class="flex items-center gap-3 rounded-2xl bg-white/50 hover:bg-white/80 border border-white/80 shadow-sm transition px-4 py-2 group">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&color=AC342C&background=DFCAB5&font-size=0.4&bold=true" alt="Avatar" class="w-8 h-8 rounded-full border border-white shadow-sm">
                                        <span class="text-xs font-bold text-slate-700 group-hover:text-guava-pinkdark transition-colors">Halo, {{ Auth::user()->name }}</span>
                                        <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-slate-600 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <div class="px-4 py-3 border-b border-slate-100/50">
                                        <p class="text-sm font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                                        <p class="text-xs text-slate-500 mt-0.5">{{ Auth::user()->email }}</p>
                                    </div>
                                    <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2 text-sm text-slate-600 hover:text-guava-pinkdark hover:bg-guava-pinkdark/5">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        {{ __('Profile') }}
                                    </x-dropdown-link>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();"
                                            class="flex items-center gap-2 text-sm text-rose-600 hover:text-rose-700 hover:bg-rose-50">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                            {{ __('Keluar') }}
                                        </x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    </div>
                </header>

                {{-- Page Content --}}
                <main class="flex-1 overflow-y-auto px-6 lg:px-10 pb-8">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
