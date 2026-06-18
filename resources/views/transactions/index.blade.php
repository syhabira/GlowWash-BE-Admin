<x-app-layout>
    @section('page-title', 'Transaksi Laundry')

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
            <form method="GET" action="{{ route('transactions.index') }}" class="w-full sm:w-auto relative">
                <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari Pelanggan, WA, atau Invoice..."
                       class="w-full sm:w-80 pl-11 pr-4 py-3 rounded-2xl bg-white/60 border-none text-sm font-medium text-slate-800 placeholder-slate-400 focus:ring-2 focus:ring-guava-pinklight focus:bg-white shadow-sm transition">
                @if($search)
                    <a href="{{ route('transactions.index') }}" class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400 hover:text-slate-600">Reset</a>
                @endif
            </form>

            <a href="{{ route('transactions.create') }}" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-gradient-to-r from-guava-red to-guava-gold text-white font-bold px-6 py-3.5 rounded-2xl shadow-lg shadow-guava-red/20 hover:scale-[1.02] hover:shadow-xl transition-all duration-300">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Transaksi Baru
            </a>
        </div>

        {{-- Transactions List --}}
        <div class="bg-white/80 backdrop-blur-xl rounded-[2.5rem] border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden">
            @if($transactions->isEmpty())
                <div class="px-6 py-20 text-center space-y-4">
                    <div class="w-16 h-16 rounded-full bg-guava-pinklight/20 flex items-center justify-center mx-auto text-guava-pinkdark">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">Tidak Ada Transaksi</h3>
                        <p class="text-sm text-slate-500 font-medium">Belum ada transaksi laundry terdaftar atau kata kunci pencarian Anda salah.</p>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-slate-400 text-xs font-bold uppercase tracking-wider">
                                <th class="px-8 py-5">Invoice</th>
                                <th class="px-6 py-5">Pelanggan</th>
                                <th class="px-6 py-5">Layanan / Berat</th>
                                <th class="px-6 py-5">Total Harga</th>
                                <th class="px-6 py-5">Pembayaran</th>
                                <th class="px-6 py-5">Status Laundry</th>
                                <th class="px-6 py-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100/50">
                            @foreach($transactions as $trx)
                                <tr class="hover:bg-white/40 transition">
                                    {{-- Invoice --}}
                                    <td class="px-8 py-5">
                                        <span class="font-extrabold text-slate-800 tracking-tight block">{{ $trx->invoice_code }}</span>
                                        <span class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider mt-0.5 block">Oleh: {{ $trx->admin->name ?? 'Admin' }}</span>
                                    </td>

                                    {{-- Customer --}}
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($trx->customer->user->name ?? 'N/A') }}&color=AC342C&background=DFCAB5&bold=true" class="w-9 h-9 rounded-full border border-white shadow-sm" alt="Avatar">
                                            <div>
                                                <p class="font-bold text-slate-800 text-sm">{{ $trx->customer->user->name ?? '-' }}</p>
                                                <a href="https://wa.me/{{ $trx->customer->phone }}" target="_blank" class="text-xs font-semibold text-slate-500 hover:text-guava-pinkdark flex items-center gap-1 transition">
                                                    <i class="fa-brands fa-whatsapp text-emerald-500"></i>
                                                    {{ $trx->customer->phone }}
                                                </a>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Service & Units --}}
                                    <td class="px-6 py-5">
                                        <p class="font-bold text-slate-800 text-sm">{{ $trx->service->service_name ?? '-' }}</p>
                                        <p class="text-xs font-semibold text-slate-400 mt-0.5">{{ number_format($trx->service_unit, 2) }} {{ $trx->service->unit ?? 'Kg' }}</p>
                                    </td>

                                    {{-- Total Price --}}
                                    <td class="px-6 py-5">
                                        <span class="font-extrabold text-slate-800">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</span>
                                    </td>

                                    {{-- Payment Method + Status Dropdown --}}
                                    <td class="px-6 py-5">
                                        <div class="space-y-2">
                                            <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider 
                                                {{ $trx->payment_method === 'Transfer' ? 'bg-indigo-50 text-indigo-600 border border-indigo-100' : 'bg-amber-50 text-amber-700 border border-amber-100' }}">
                                                {{ $trx->payment_method }}
                                            </span>

                                            <form method="POST" action="{{ route('transactions.update-payment-status', $trx->id) }}" class="inline-block">
                                                @csrf
                                                @method('PATCH')
                                                <select name="payment_status" onchange="this.form.submit()" class="text-xs font-bold uppercase tracking-wider rounded-xl border px-3 py-1.5 shadow-sm transition
                                                    {{ $trx->payment_status === 'paid' ? 'bg-emerald-50 border-emerald-200 text-emerald-700 focus:border-emerald-400 focus:ring-emerald-400' : 'bg-rose-50 border-rose-200 text-rose-700 focus:border-rose-400 focus:ring-rose-400' }}">
                                                    <option value="pending" {{ $trx->payment_status === 'pending' ? 'selected' : '' }}>Belum Bayar</option>
                                                    <option value="paid" {{ $trx->payment_status === 'paid' ? 'selected' : '' }}>Lunas</option>
                                                </select>
                                            </form>

                                            {{-- Show payment proof if Transfer --}}
                                             @if($trx->payment_method === 'Transfer')
                                                 <div class="flex flex-col gap-1">
                                                     @if($trx->payment_proof || $trx->payment_proof_url)
                                                         <a href="{{ $trx->payment_proof_url ?? asset('storage/' . $trx->payment_proof) }}" target="_blank" class="inline-flex items-center gap-1 text-[10px] font-bold text-indigo-500 hover:text-indigo-700 transition">
                                                             <i class="fa-solid fa-image"></i> Lihat Bukti
                                                         </a>
                                                         <button @click="$dispatch('open-payment-proof-modal', { id: {{ $trx->id }}, invoice: '{{ $trx->invoice_code }}' })" class="text-left text-[9px] font-bold text-slate-500 hover:text-indigo-600 transition">
                                                             <i class="fa-solid fa-upload"></i> Ganti Bukti
                                                         </button>
                                                     @else
                                                         <button @click="$dispatch('open-payment-proof-modal', { id: {{ $trx->id }}, invoice: '{{ $trx->invoice_code }}' })" class="inline-flex items-center gap-1 text-[10px] font-bold text-amber-600 hover:text-amber-700 transition">
                                                             <i class="fa-solid fa-upload"></i> Upload Bukti
                                                         </button>
                                                     @endif
                                                 </div>
                                             @endif
                                        </div>
                                    </td>

                                    {{-- Status Laundry Progress --}}
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <form method="POST" action="{{ route('transactions.update-status', $trx->id) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" onchange="this.form.submit()" class="text-xs font-bold uppercase tracking-wider rounded-xl bg-white border border-slate-200 px-3 py-1.5 shadow-sm text-slate-700 focus:border-guava-pinkdark focus:ring-guava-pinkdark transition">
                                                    <option value="antrian" {{ $trx->status === 'antrian' ? 'selected' : '' }}>Antrian</option>
                                                    <option value="dicuci" {{ $trx->status === 'dicuci' ? 'selected' : '' }}>Dicuci</option>
                                                    <option value="disetrika" {{ $trx->status === 'disetrika' ? 'selected' : '' }}>Disetrika</option>
                                                    <option value="siap diambil" {{ $trx->status === 'siap diambil' ? 'selected' : '' }}>Siap Diambil</option>
                                                    <option value="diambil" {{ $trx->status === 'diambil' ? 'selected' : '' }}>Diambil</option>
                                                </select>
                                            </form>
                                        </div>
                                    </td>

                                    {{-- Actions --}}
                                    <td class="px-8 py-5 text-right space-y-1 sm:space-y-0 sm:space-x-1.5">
                                        {{-- Upload / View Condition Photos --}}
                                        <button @click="$dispatch('open-condition-modal', { id: {{ $trx->id }}, invoice: '{{ $trx->invoice_code }}' })" class="inline-flex items-center justify-center p-2 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-600 shadow-sm transition-all duration-300" title="Upload Foto Kondisi">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        </button>

                                        {{-- View existing condition photos --}}
                                        @if($trx->condition_photo)
                                            <a href="{{ asset('storage/' . $trx->condition_photo) }}" target="_blank" class="inline-flex items-center justify-center p-2 rounded-xl bg-guava-green/10 text-guava-green hover:bg-guava-green/20 shadow-sm transition-all duration-300" title="Foto Kondisi Baju">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            </a>
                                        @endif
                                        @foreach($trx->images as $img)
                                            <a href="{{ $img->url }}" target="_blank" class="inline-flex items-center justify-center p-2 rounded-xl bg-guava-green/10 text-guava-green hover:bg-guava-green/20 shadow-sm transition-all duration-300" title="Foto {{ ucfirst($img->image_type) }}">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            </a>
                                        @endforeach

                                        {{-- Print Receipt --}}
                                        <a href="{{ route('transactions.print', $trx->id) }}" target="_blank" class="inline-flex items-center justify-center p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition" title="Cetak Struk">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-3a2 2 0 00-2-2H9a2 2 0 00-2 2v3a2 2 0 002 2zm5-17h-2.586a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 1H4a2 2 0 00-2 2v2m16 0V3a2 2 0 00-2-2h-2.586a1 1 0 00-.707.293L10.293 3.707a1 1 0 01-.707.293H7"/></svg>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Links --}}
                <div class="px-8 py-5 border-t border-slate-100">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- Condition Photo Upload Modal (Alpine.js) --}}
    <div x-data="{ open: false, trxId: null, invoice: '' }"
         @open-condition-modal.window="open = true; trxId = $event.detail.id; invoice = $event.detail.invoice"
         x-show="open"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4">

        {{-- Backdrop --}}
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/40 backdrop-blur-sm"></div>

        {{-- Modal Panel --}}
        <div x-show="open" x-transition
             class="relative bg-white rounded-3xl shadow-2xl w-full max-w-lg p-8 z-10 border border-white/50">
            
            <button @click="open = false" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 transition">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <h3 class="text-lg font-extrabold text-slate-800 mb-1">📷 Upload Foto Kondisi Pakaian</h3>
            <p class="text-sm text-slate-500 font-medium mb-6">Invoice: <span class="font-bold text-slate-700" x-text="invoice"></span></p>

            <form :action="'/transactions/' + trxId + '/condition-photos'" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                {{-- Before Photo --}}
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Foto Sebelum (Before)</label>
                    <input type="file" name="before" accept="image/*"
                           class="block w-full text-sm text-slate-600 font-medium
                                  file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0
                                  file:text-sm file:font-bold
                                  file:bg-sky-50 file:text-sky-600
                                  hover:file:bg-sky-100 transition cursor-pointer">
                </div>

                {{-- After Photo --}}
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Foto Sesudah (After)</label>
                    <input type="file" name="after" accept="image/*"
                           class="block w-full text-sm text-slate-600 font-medium
                                  file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0
                                  file:text-sm file:font-bold
                                  file:bg-emerald-50 file:text-emerald-600
                                  hover:file:bg-emerald-100 transition cursor-pointer">
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" @click="open = false" class="flex-1 py-3 rounded-2xl border border-slate-200 text-slate-600 font-bold text-sm hover:bg-slate-50 transition">Batal</button>
                    <button type="submit" class="flex-1 py-3 rounded-2xl bg-gradient-to-r from-guava-red to-guava-gold text-white font-bold text-sm shadow-lg shadow-guava-red/20 hover:scale-[1.02] transition-all duration-300">Upload Foto</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Payment Proof Upload Modal (Alpine.js) --}}
    <div x-data="{ open: false, trxId: null, invoice: '' }"
         @open-payment-proof-modal.window="open = true; trxId = $event.detail.id; invoice = $event.detail.invoice"
         x-show="open"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4">

        {{-- Backdrop --}}
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/40 backdrop-blur-sm"></div>

        {{-- Modal Panel --}}
        <div x-show="open" x-transition
             class="relative bg-white rounded-3xl shadow-2xl w-full max-w-lg p-8 z-10 border border-white/50">
            
            <button @click="open = false" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 transition">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <h3 class="text-lg font-extrabold text-slate-800 mb-1">💳 Upload Bukti Pembayaran</h3>
            <p class="text-sm text-slate-500 font-medium mb-6">Invoice: <span class="font-bold text-slate-700" x-text="invoice"></span></p>

            <form :action="'/transactions/' + trxId + '/payment-status'" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PATCH')
                
                <input type="hidden" name="payment_status" value="paid">

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Foto Bukti Transfer</label>
                    <input type="file" name="payment_proof" accept="image/*" required
                           class="block w-full text-sm text-slate-600 font-medium
                                  file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0
                                  file:text-sm file:font-bold
                                  file:bg-indigo-50 file:text-indigo-600
                                  hover:file:bg-indigo-100 transition cursor-pointer">
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" @click="open = false" class="flex-1 py-3 rounded-2xl border border-slate-200 text-slate-600 font-bold text-sm hover:bg-slate-50 transition">Batal</button>
                    <button type="submit" class="flex-1 py-3 rounded-2xl bg-gradient-to-r from-guava-red to-guava-gold text-white font-bold text-sm shadow-lg shadow-guava-red/20 hover:scale-[1.02] transition-all duration-300">Simpan Bukti</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>