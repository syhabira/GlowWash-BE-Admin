{{-- Desktop Sidebar (Slim, Icon Only) --}}
<aside class="hidden lg:flex w-[80px] bg-transparent h-full flex-col items-center py-6 border-r border-white/20 shrink-0 z-20">
    {{-- Logo Area --}}
    <div class="mb-10">
        <a href="{{ route('dashboard') }}" class="flex items-center justify-center">
            <div class="w-16 h-16 flex items-center justify-center hover:scale-105 transition-all duration-300">
                <img src="{{ asset('img/real.svg') }}" alt="Logo" class="w-12 h-12 object-contain"> 
            </div>
        </a>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 flex flex-col items-center gap-6 w-full overflow-y-auto overflow-x-hidden">
        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}" class="relative group w-12 h-12 rounded-full flex items-center justify-center transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-white shadow-sm text-slate-800' : 'text-slate-500 hover:bg-white/40 hover:text-slate-800' }}" title="Dashboard">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
            </svg>
        </a>

        {{-- Transaksi --}}
        <a href="{{ route('transactions.index') }}" class="relative group w-12 h-12 rounded-full flex items-center justify-center transition-all duration-300 {{ request()->routeIs('transactions.*') ? 'bg-white shadow-sm text-slate-800' : 'text-slate-500 hover:bg-white/40 hover:text-slate-800' }}" title="Transaksi">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            @php $activeCount = \App\Models\Transaction::whereNotIn('status', ['diambil'])->count(); @endphp
            @if($activeCount > 0)
                <span class="absolute top-2 right-2 w-2 h-2 bg-guava-pinkdark rounded-full"></span>
            @endif
        </a>

        {{-- Pelanggan --}}
        <a href="{{ route('customers.index') }}" class="relative group w-12 h-12 rounded-full flex items-center justify-center transition-all duration-300 {{ request()->routeIs('customers.*') ? 'bg-white shadow-sm text-slate-800' : 'text-slate-500 hover:bg-white/40 hover:text-slate-800' }}" title="Pelanggan">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
        </a>

        {{-- Layanan --}}
        <a href="{{ route('services.index') }}" class="relative group w-12 h-12 rounded-full flex items-center justify-center transition-all duration-300 {{ request()->routeIs('services.*') ? 'bg-white shadow-sm text-slate-800' : 'text-slate-500 hover:bg-white/40 hover:text-slate-800' }}" title="Layanan">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
            </svg>
        </a>

        {{-- Profile --}}
        <a href="{{ route('profile.edit') }}" class="relative group w-12 h-12 rounded-full flex items-center justify-center transition-all duration-300 {{ request()->routeIs('profile.*') ? 'bg-white shadow-sm text-slate-800' : 'text-slate-500 hover:bg-white/40 hover:text-slate-800' }}" title="Pengaturan">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </a>
    </nav>

    {{-- Bottom: Logout --}}
    <div class="mt-auto">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-12 h-12 rounded-full flex items-center justify-center bg-guava-pinkdark text-white shadow-md shadow-guava-pinkdark/40 hover:scale-105 transition-all duration-300" title="Keluar">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
            </button>
        </form>
    </div>
</aside>

{{-- Mobile Sidebar (Slide-in) --}}
<aside x-show="sidebarOpen"
       x-transition:enter="transition transform ease-out duration-300"
       x-transition:enter-start="-translate-x-full"
       x-transition:enter-end="translate-x-0"
       x-transition:leave="transition transform ease-in duration-200"
       x-transition:leave-start="translate-x-0"
       x-transition:leave-end="-translate-x-full"
       class="fixed inset-y-0 left-0 w-[280px] bg-white shadow-2xl z-40 flex flex-col lg:hidden rounded-r-[2.5rem]" x-cloak>
    {{-- Close + Logo --}}
    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <x-application-logo class="w-10 h-10" />
            <span class="text-base font-bold text-slate-900">GlowWash</span>
        </div>
        <button @click="sidebarOpen = false" class="p-2 rounded-lg hover:bg-slate-100 text-slate-400 transition">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- Mobile Nav (with text) --}}
    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-guava-pinkdark text-white shadow-md shadow-guava-pinkdark/30' : 'text-slate-600 hover:bg-slate-50' }}">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
            Dashboard
        </a>

        <a href="{{ route('transactions.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition {{ request()->routeIs('transactions.*') ? 'bg-guava-pinkdark text-white shadow-md shadow-guava-pinkdark/30' : 'text-slate-600 hover:bg-slate-50' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Transaksi
        </a>

        <a href="{{ route('customers.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition {{ request()->routeIs('customers.*') ? 'bg-guava-pinkdark text-white shadow-md shadow-guava-pinkdark/30' : 'text-slate-600 hover:bg-slate-50' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            Pelanggan
        </a>

        <a href="{{ route('services.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition {{ request()->routeIs('services.*') ? 'bg-guava-pinkdark text-white shadow-md shadow-guava-pinkdark/30' : 'text-slate-600 hover:bg-slate-50' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
            Layanan
        </a>
    </nav>

    <div class="px-4 py-6 border-t border-slate-100">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center justify-center gap-3 w-full px-4 py-3 rounded-2xl text-sm font-medium text-rose-600 bg-rose-50 hover:bg-rose-100 transition">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Keluar
            </button>
        </form>
    </div>
</aside>
