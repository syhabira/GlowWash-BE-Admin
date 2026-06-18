<x-app-layout>
    @section('page-title', 'Master Data Layanan')

    <div class="max-w-7xl mx-auto space-y-6">
        {{-- Success / Error Toast Alerts --}}
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="fixed bottom-5 right-5 z-50 bg-emerald-500 text-white px-6 py-4 rounded-2xl shadow-xl flex items-center gap-3 border border-white/20 animate-slide-in">
                <svg class="w-6 h-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div class="font-bold text-sm">{{ session('success') }}</div>
                <button @click="show = false" class="text-white/60 hover:text-white transition"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
        @endif

        {{-- Top Bar Actions --}}
        <div class="flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
            {{-- Search Bar --}}
            <form method="GET" action="{{ route('services.index') }}" class="w-full sm:w-auto relative">
                <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari layanan, harga, atau unit..."
                       class="w-full sm:w-80 pl-11 pr-4 py-3 rounded-2xl bg-white/60 border-none text-sm font-medium text-slate-800 placeholder-slate-400 focus:ring-2 focus:ring-guava-gold/50 focus:bg-white shadow-sm transition">
                @if($search)
                    <a href="{{ route('services.index') }}" class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400 hover:text-slate-600">Reset</a>
                @endif
            </form>

            <a href="{{ route('services.create') }}" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-gradient-to-r from-guava-red to-guava-gold text-white font-bold px-6 py-3.5 rounded-2xl shadow-lg shadow-guava-red/20 hover:scale-[1.02] hover:shadow-xl transition-all duration-300">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Tambah Layanan Baru
            </a>
        </div>

        {{-- Services Table/Grid --}}
        <div class="bg-white/80 backdrop-blur-xl rounded-[2.5rem] border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden">
            @if($services->isEmpty())
                <div class="px-6 py-20 text-center space-y-4">
                    <div class="w-16 h-16 rounded-full bg-guava-dominant/20 flex items-center justify-center mx-auto text-guava-leaf">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">Layanan Kosong</h3>
                        <p class="text-sm text-slate-500 font-medium">Belum ada layanan laundry terdaftar atau pencarian Anda salah.</p>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-slate-400 text-xs font-bold uppercase tracking-wider">
                                <th class="px-8 py-5">Nama Layanan</th>
                                <th class="px-6 py-5">Harga Per Unit</th>
                                <th class="px-6 py-5">Satuan Unit</th>
                                <th class="px-6 py-5">Terakhir Diperbarui</th>
                                <th class="px-8 py-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100/50">
                            @foreach($services as $svc)
                                <tr class="hover:bg-white/40 transition">
                                    {{-- Service Name --}}
                                    <td class="px-8 py-5">
                                        <span class="font-extrabold text-slate-800 text-sm block">{{ $svc->service_name }}</span>
                                    </td>

                                    {{-- Price --}}
                                    <td class="px-6 py-5">
                                        <span class="font-extrabold text-slate-800 text-sm">Rp {{ number_format($svc->price, 0, ',', '.') }}</span>
                                    </td>

                                    {{-- Unit Badge --}}
                                    <td class="px-6 py-5">
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider 
                                            {{ $svc->unit === 'Kg' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-guava-dominant/30 text-guava-leaf border border-guava-dominant' }}">
                                            Per {{ $svc->unit }}
                                        </span>
                                    </td>

                                    {{-- Updated At --}}
                                    <td class="px-6 py-5 text-slate-500 text-sm font-medium">
                                        {{ $svc->updated_at->diffForHumans() }}
                                    </td>

                                    {{-- Actions --}}
                                    <td class="px-8 py-5 text-right space-x-1.5 whitespace-nowrap">
                                        {{-- Edit --}}
                                        <a href="{{ route('services.edit', $svc->id) }}" class="inline-flex items-center justify-center p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition" title="Edit Layanan">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </a>

                                        {{-- Delete --}}
                                        @if(\App\Models\Service::count() > 1)
                                        <form method="POST" action="{{ route('services.destroy', $svc->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan ini?')" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center p-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 transition" title="Hapus Layanan">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Links --}}
                <div class="px-8 py-5 border-t border-slate-100">
                    {{ $services->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>