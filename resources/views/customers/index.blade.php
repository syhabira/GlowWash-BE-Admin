<x-app-layout>
    @section('page-title', 'Daftar Pelanggan')

    <div class="max-w-7xl mx-auto space-y-6">
        {{-- Success / Error Toast Alerts --}}
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="fixed bottom-5 right-5 z-50 bg-emerald-500 text-white px-6 py-4 rounded-2xl shadow-xl flex items-center gap-3 border border-white/20 animate-slide-in">
                <svg class="w-6 h-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div class="font-bold text-sm">{{ session('success') }}</div>
                <button @click="show = false" class="text-white/60 hover:text-white transition"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
        @endif

        {{-- Top Actions --}}
        <div class="flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
            {{-- Search Bar --}}
            <form method="GET" action="{{ route('customers.index') }}" class="w-full sm:w-auto relative">
                <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari Pelanggan (Nama, WA, Alamat)..."
                       class="w-full sm:w-80 pl-11 pr-4 py-3 rounded-2xl bg-white/60 border-none text-sm font-medium text-slate-800 placeholder-slate-400 focus:ring-2 focus:ring-guava-pinklight focus:bg-white shadow-sm transition">
                @if($search)
                    <a href="{{ route('customers.index') }}" class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400 hover:text-slate-600">Reset</a>
                @endif
            </form>

            <a href="{{ route('customers.create') }}" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-gradient-to-r from-guava-red to-guava-gold text-white font-bold px-6 py-3.5 rounded-2xl shadow-lg shadow-guava-red/20 hover:scale-[1.02] hover:shadow-xl transition-all duration-300">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                Tambah Pelanggan
            </a>
        </div>

        {{-- Customers Table Card --}}
        <div class="bg-white/80 backdrop-blur-xl rounded-[2.5rem] border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden">
            @if($customers->isEmpty())
                <div class="px-6 py-20 text-center space-y-4">
                    <div class="w-16 h-16 rounded-full bg-guava-pinklight/20 flex items-center justify-center mx-auto text-guava-pinkdark">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">Tidak Ada Pelanggan</h3>
                        <p class="text-sm text-slate-500 font-medium">Belum ada data pelanggan terdaftar atau pencarian Anda salah.</p>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-slate-400 text-xs font-bold uppercase tracking-wider">
                                <th class="px-8 py-5">Nama Pelanggan</th>
                                <th class="px-6 py-5">Email Login</th>
                                <th class="px-6 py-5">No. WhatsApp</th>
                                <th class="px-6 py-5">Alamat</th>
                                <th class="px-6 py-5">Terdaftar Pada</th>
                                <th class="px-8 py-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100/50">
                            @foreach($customers as $cust)
                                <tr class="hover:bg-white/40 transition">
                                    {{-- Customer Name & Avatar --}}
                                    <td class="px-8 py-5">
                                        <div class="flex items-center gap-3">
                                            {{-- Diperbaiki: Warna avatar disesuaikan agar serasi dengan skema warna baru --}}
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($cust->user->name ?? 'N/A') }}&color=AC342C&background=DFCAB5&bold=true" class="w-10 h-10 rounded-full border border-white shadow-sm" alt="Avatar">
                                            <span class="font-extrabold text-slate-800 text-sm block">{{ $cust->user->name ?? '-' }}</span>
                                        </div>
                                    </td>

                                    {{-- Email --}}
                                    <td class="px-6 py-5">
                                        <span class="text-sm text-slate-600 font-semibold">{{ $cust->user->email ?? '-' }}</span>
                                    </td>

                                    {{-- Phone (Clickable WhatsApp Link) --}}
                                    <td class="px-6 py-5">
                                        <a href="https://wa.me/{{ $cust->phone }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-100 hover:bg-emerald-100/70 transition">
                                            <i class="fa-brands fa-whatsapp text-emerald-500 text-sm"></i>
                                            {{ $cust->phone }}
                                        </a>
                                    </td>

                                    {{-- Address --}}
                                    <td class="px-6 py-5">
                                        <span class="text-sm text-slate-500 font-medium max-w-xs block truncate" title="{{ $cust->address }}">{{ $cust->address }}</span>
                                    </td>

                                    {{-- Date Created --}}
                                    <td class="px-6 py-5 text-slate-500 text-sm font-medium">
                                        {{ $cust->created_at->format('d M Y') }}
                                    </td>

                                    {{-- Actions --}}
                                    <td class="px-8 py-5 text-right space-x-1.5 whitespace-nowrap">
                                        {{-- Edit --}}
                                        <a href="{{ route('customers.edit', $cust->id) }}" class="inline-flex items-center justify-center p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition" title="Edit Pelanggan">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </a>

                                        {{-- Delete --}}
                                        <form method="POST" action="{{ route('customers.destroy', $cust->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center p-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 transition" title="Hapus Pelanggan">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Links --}}
                <div class="px-8 py-5 border-t border-slate-100">
                    {{ $customers->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>