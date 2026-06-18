<x-app-layout>
    @section('page-title', 'Tambah Pelanggan Baru')

    <div class="max-w-xl mx-auto">
        <div class="bg-white/80 backdrop-blur-xl rounded-[2.5rem] p-8 sm:p-10 border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Data Pelanggan</h2>
                    <p class="text-sm font-medium text-slate-500 mt-1">Daftarkan pelanggan baru ke ekosistem GlowWash.</p>
                </div>
                <a href="{{ route('customers.index') }}" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali
                </a>
            </div>

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-100 p-4 text-sm font-semibold text-rose-800 space-y-1">
                    <div class="flex items-center gap-2 text-rose-600">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Silakan koreksi kesalahan berikut:</span>
                    </div>
                    <ul class="list-disc pl-7 mt-2 space-y-0.5 text-xs text-rose-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('customers.store') }}" class="space-y-6" onsubmit="showSpinner()">
                @csrf

                {{-- Name --}}
                <div>
                    <label for="name" class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required placeholder="Nama lengkap pelanggan"
                           class="w-full rounded-2xl border-slate-200 bg-white/60 px-4 py-3.5 text-sm font-medium text-slate-800 focus:border-guava-pinkdark focus:ring-guava-pinkdark shadow-sm transition">
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-bold text-slate-700 mb-2">Alamat Email (untuk login)</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="email@domain.com"
                               class="w-full rounded-2xl border-slate-200 bg-white/60 px-4 py-3.5 text-sm font-medium text-slate-800 focus:border-guava-pinkdark focus:ring-guava-pinkdark shadow-sm transition">
                    </div>

                    {{-- Default Password --}}
                    <div>
                        <label for="password" class="block text-sm font-bold text-slate-700 mb-2">Password Akun</label>
                        <input id="password" name="password" type="text" value="{{ old('password', 'pelanggan123') }}" required placeholder="Minimal 8 karakter"
                               class="w-full rounded-2xl border-slate-200 bg-white/60 px-4 py-3.5 text-sm font-medium text-slate-800 focus:border-guava-pinkdark focus:ring-guava-pinkdark shadow-sm transition">
                    </div>
                </div>

                {{-- Phone WhatsApp --}}
                <div>
                    <label for="phone" class="block text-sm font-bold text-slate-700 mb-2">No. WhatsApp Aktif</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone') }}" required placeholder="Contoh: 628123456789"
                           class="w-full rounded-2xl border-slate-200 bg-white/60 px-4 py-3.5 text-sm font-medium text-slate-800 focus:border-guava-pinkdark focus:ring-guava-pinkdark shadow-sm transition">
                    <p class="text-[10px] text-slate-400 font-semibold mt-1">Masukkan nomor lengkap diawali kode negara tanpa tanda "+" (contoh: 6281299887766)</p>
                </div>

                {{-- Address --}}
                <div>
                    <label for="address" class="block text-sm font-bold text-slate-700 mb-2">Alamat Lengkap</label>
                    <textarea id="address" name="address" rows="3" required placeholder="Alamat penjemputan/pengantaran laundry..."
                              class="w-full rounded-2xl border-slate-200 bg-white/60 px-4 py-3.5 text-sm font-medium text-slate-800 focus:border-guava-pinkdark focus:ring-guava-pinkdark shadow-sm transition">{{ old('address') }}</textarea>
                </div>

                {{-- Action Buttons --}}
                <div class="flex items-center gap-4 pt-4 border-t border-slate-100">
                    <button type="submit" id="submitBtn" class="flex-1 flex items-center justify-center gap-2 bg-gradient-to-r from-guava-red to-guava-gold text-white font-bold py-4 px-6 rounded-2xl shadow-lg shadow-guava-red/20 hover:scale-[1.01] hover:shadow-xl transition-all duration-300">
                        <span id="btnText" class="flex items-center gap-2">
                            Daftarkan Pelanggan
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        </span>
                        <div id="btnSpinner" class="hidden w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showSpinner() {
            const submitBtn = document.getElementById('submitBtn');
            if (submitBtn) submitBtn.disabled = true;
            
            const form = document.querySelector('form');
            if (form) {
                form.classList.add('pointer-events-none', 'opacity-60');
            }
            
            document.getElementById('btnText').classList.add('hidden');
            document.getElementById('btnSpinner').classList.remove('hidden');
            return true;
        }
    </script>
</x-app-layout>
