<x-app-layout>
    @section('page-title', 'Main Dashboard')
    @section('page-subtitle', 'Ringkasan data laundry hari ini')

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Top Grid (Activity & Team) --}}
        <div class="grid gap-6 lg:grid-cols-3">
            {{-- Activity Card (Real dynamic daily statistics) --}}
            <div class="bg-white/80 backdrop-blur-xl rounded-[2rem] p-6 border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-all duration-300">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">Volume Transaksi</h3>
                        <p class="text-xs font-semibold text-slate-400">5 Hari Terakhir</p>
                    </div>
                    {{-- Diperbaiki: bg menggunakan wisteria light lembut dan teks mengikuti wisteria dark --}}
                    <div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-guava-pinklight/20 text-guava-pinkdark font-bold text-xs">
                        <i class="fa-solid fa-chart-line"></i> Terkini
                    </div>
                </div>
                
                {{-- Dynamic Bar Chart --}}
                <div class="flex items-end justify-between h-32 px-2">
                    @foreach($activityData as $day)
                        <div class="flex flex-col items-center gap-2 flex-1 group">
                            <div class="w-2.5 rounded-full bg-gradient-to-t from-guava-pinkdark to-guava-pinklight group-hover:scale-y-110 transition-transform origin-bottom duration-300" style="height: {{ $day['height_percent'] }}px;" title="{{ $day['count'] }} transaksi"></div>
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider group-hover:text-guava-pinkdark transition-colors">{{ $day['label'] }}</span>
                            <span class="text-[10px] font-extrabold text-slate-800 -mt-1 hidden group-hover:block transition-all">{{ $day['count'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Team/Stats Card --}}
            <div class="lg:col-span-1 bg-white/40 backdrop-blur-xl rounded-[2rem] p-6 border border-white shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-slate-800">Stats Ringkasan</h3>
                    <button class="text-slate-400 hover:text-slate-600 transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"/></svg>
                    </button>
                </div>
                
                <div class="space-y-5">
                    {{-- Transaksi --}}
                    <a href="{{ route('transactions.index') }}" class="flex items-center justify-between group cursor-pointer p-2 -mx-2 rounded-xl hover:bg-white/50 transition">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-guava-pinkdark/10 flex items-center justify-center">
                                <svg class="w-5 h-5 text-guava-pinkdark" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800">Total Transaksi</p>
                                <p class="text-[11px] text-slate-500 font-medium">Platform</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="px-3 py-1 bg-white rounded-full text-xs font-bold text-slate-600 shadow-sm">{{ number_format($totalTransactions) }} tasks</span>
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-guava-pinkdark transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </a>

                    {{-- Pelanggan --}}
                    <a href="{{ route('customers.index') }}" class="flex items-center justify-between group cursor-pointer p-2 -mx-2 rounded-xl hover:bg-white/50 transition">
                        <div class="flex items-center gap-3">
                            {{-- Diperbaiki: Menggunakan base warna guava-green (yang sudah kamu amanin di config) --}}
                            <div class="w-10 h-10 rounded-full bg-guava-green/10 flex items-center justify-center">
                                <svg class="w-5 h-5 text-guava-green" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800">Pelanggan</p>
                                <p class="text-[11px] text-slate-500 font-medium">Customer</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="px-3 py-1 bg-white rounded-full text-xs font-bold text-slate-600 shadow-sm">{{ number_format($totalCustomers) }} users</span>
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-guava-green transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </a>

                    {{-- Pendapatan --}}
                    <div class="flex items-center justify-between group cursor-pointer p-2 -mx-2 rounded-xl hover:bg-white/50 transition">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-guava-pinklight/30 flex items-center justify-center">
                                <svg class="w-5 h-5 text-guava-pinkdark" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800">Pendapatan</p>
                                <p class="text-[11px] text-slate-500 font-medium">Revenue</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="px-3 py-1 bg-white rounded-full text-xs font-bold text-slate-600 shadow-sm">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-guava-pinkdark transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Quick Actions (Premium Shortcut Card) --}}
            <div class="lg:col-span-1 transform rotate-3 hover:rotate-0 transition-transform duration-300">
                <div class="bg-white rounded-3xl p-6 shadow-[0_15px_40px_rgb(0,0,0,0.08)] relative h-full flex flex-col justify-between">
                    <div class="absolute top-4 right-4 w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center shadow-sm">
                        <i class="fa-solid fa-bolt text-guava-pinkdark"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-slate-800 leading-tight mb-1">Aksi Cepat</h3>
                        <p class="text-[11px] font-bold text-slate-400 mb-4">Kasir: {{ Auth::user()->name }}</p>
                        
                        <div class="space-y-2.5">
                            <a href="{{ route('transactions.create') }}" class="flex items-center gap-2.5 px-4 py-2.5 rounded-2xl bg-guava-pinklight/10 text-guava-pinkdark hover:bg-guava-pinklight/25 font-bold text-xs border border-guava-pinklight/20 transition-all">
                                <i class="fa-solid fa-plus"></i> Transaksi Baru
                            </a>
                            {{-- Diperbaiki: Menggunakan kelas text-guava-green dan bg-guava-green/20 agar selaras --}}
                            <a href="{{ route('customers.create') }}" class="flex items-center gap-2.5 px-4 py-2.5 rounded-2xl bg-guava-green/10 text-guava-green hover:bg-guava-green/20 font-bold text-xs border border-guava-green/20 transition-all">
                                <i class="fa-solid fa-user-plus"></i> Tambah Pelanggan
                            </a>
                            <a href="{{ route('services.create') }}" class="flex items-center gap-2.5 px-4 py-2.5 rounded-2xl bg-slate-50 text-slate-600 hover:bg-slate-100 font-bold text-xs border border-slate-100 transition-all">
                                <i class="fa-solid fa-shirt"></i> Tambah Layanan
                            </a>
                        </div>
                    </div>

                    <div class="flex items-center gap-1.5 mt-5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-[10px] font-bold text-slate-500">Sistem Pos Aktif</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Status Pipeline --}}
        <div class="bg-white/60 backdrop-blur-xl rounded-[2rem] p-6 border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-4">
                    <h3 class="text-xl font-bold text-slate-800">Status Pipeline</h3>
                    <span class="text-sm text-slate-500 font-medium">{{ $todayTransactions }} transaksi hari ini</span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                @php
                    // Diperbaiki: Warna status konfigurasinya dialihkan ke wisteria-periwinkle (guava)
                    $statusConfig = [
                        'antrian'     => ['label' => 'Antrian',      'color' => 'bg-guava-dominant/40', 'text' => 'text-guava-dark'],
                        'dicuci'      => ['label' => 'Dicuci',        'color' => 'bg-white',            'text' => '<text-slate-8></text-slate-8>00'],
                        'disetrika'   => ['label' => 'Disetrika',     'color' => 'bg-guava-gold/20',     'text' => 'text-guava-leaf'],
                        'siap diambil'=> ['label' => 'Siap Diambil',  'color' => 'bg-white',             'text' => 'text-slate-800', 'ring' => 'ring-1 ring-slate-200'],
                        'diambil'     => ['label' => 'Diambil',       'color' => 'bg-guava-red',         'text' => 'text-white'],
                    ];
                @endphp

                @foreach($statusConfig as $key => $config)
                    <a href="{{ route('dashboard', ['status' => ($statusFilter === $key ? null : $key)]) }}" 
                       class="rounded-2xl {{ $config['color'] }} {{ $config['ring'] ?? '' }} p-5 hover:scale-[1.03] transition-all duration-300 shadow-sm block {{ $statusFilter === $key ? 'ring-4 ring-guava-pinkdark/50 scale-[1.03]' : '' }}"
                       title="Klik untuk memfilter Transaksi Terbaru">
                        <p class="text-3xl font-black {{ $config['text'] }} mb-1">{{ $statusCounts[$key] ?? 0 }}</p>
                        <p class="text-xs font-bold {{ $config['text'] }} opacity-80 uppercase tracking-wider flex items-center justify-between">
                            {{ $config['label'] }}
                            @if($statusFilter === $key)
                                <span class="w-1.5 h-1.5 rounded-full bg-guava-pinkdark animate-ping"></span>
                            @endif
                        </p>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Recent Transactions List --}}
        <div class="bg-white/80 backdrop-blur-xl rounded-[2rem] border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-3">
                    <h3 class="text-xl font-bold text-slate-800">Transaksi Terbaru</h3>
                    @if($statusFilter)
                        <span class="px-2.5 py-1 bg-guava-pinklight/20 text-guava-pinkdark rounded-full text-xs font-bold uppercase tracking-wider flex items-center gap-1.5">
                            {{ $statusFilter }}
                            <a href="{{ route('dashboard') }}" class="hover:text-rose-700 transition" title="Hapus filter"><i class="fa-solid fa-circle-xmark"></i></a>
                        </span>
                    @endif
                </div>
                <a href="{{ route('transactions.index') }}" class="text-sm font-bold text-guava-pinkdark hover:text-guava-pinklight transition">Lihat Semua &rarr;</a>
            </div>

            @if($recentTransactions->isEmpty())
                <div class="px-6 py-10 text-center">
                    <p class="text-sm text-slate-500 font-medium">Belum ada transaksi</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($recentTransactions as $trx)
                        <div class="flex items-center justify-between bg-white/50 hover:bg-white rounded-2xl p-4 transition shadow-sm border border-white">
                            <div class="flex items-center gap-4">
                                {{-- Diperbaiki: Avatar hex color disesuaikan dengan wisteria & periwinkle --}}
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($trx->customer->user->name ?? 'N/A') }}&color=AC342C&background=DFCAB5&bold=true" class="w-10 h-10 rounded-full shadow-sm" alt="">
                                <div>
                                    <p class="font-bold text-slate-800">{{ $trx->customer->user->name ?? '-' }}</p>
                                    <p class="text-xs font-semibold text-slate-400">{{ $trx->invoice_code }} &bull; {{ $trx->service->service_name ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-6">
                                <div class="text-right">
                                    <p class="font-bold text-slate-800">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</p>
                                    <p class="text-xs font-bold text-slate-400">{{ $trx->created_at->format('d M, H:i') }}</p>
                                </div>
                                <span class="px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-guava-pinklight/20 text-guava-pinkdark">
                                    {{ ucfirst($trx->status) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</x-app-layout>