<x-app-layout>
    @section('page-title', 'Buat Transaksi Baru')

    <div class="max-w-3xl mx-auto">
        <div class="bg-white/80 backdrop-blur-xl rounded-[2.5rem] p-8 sm:p-10 border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Form Transaksi</h2>
                    <p class="text-sm font-medium text-slate-500 mt-1">Masukkan rincian laundry pelanggan di bawah ini.</p>
                </div>
                <a href="{{ route('transactions.index') }}" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition flex items-center gap-1">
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

            <form method="POST" action="{{ route('transactions.store') }}" enctype="multipart/form-data" class="space-y-6" id="trxForm" onsubmit="showSpinner()">
                @csrf

                {{-- Customer Selection --}}
                <div>
                    <label for="customer_id" class="block text-sm font-bold text-slate-700 mb-2">Pelanggan / Customer</label>
                    <div class="relative">
                        <select id="customer_id" name="customer_id" required class="w-full rounded-2xl border-slate-200 bg-white/60 px-4 py-3.5 text-sm font-medium text-slate-800 focus:border-guava-pinkdark focus:ring-guava-pinkdark shadow-sm transition">
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach($customers as $cust)
                                <option value="{{ $cust->id }}" {{ old('customer_id') == $cust->id ? 'selected' : '' }}>
                                    {{ $cust->user->name ?? '-' }} ({{ $cust->phone }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <p class="text-xs text-slate-400 font-semibold mt-1">Belum mendaftarkan pelanggan? <a href="{{ route('customers.create') }}" class="text-guava-pinkdark hover:underline">Tambah Baru</a></p>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    {{-- Service Selection --}}
                    <div>
                        <label for="service_id" class="block text-sm font-bold text-slate-700 mb-2">Layanan Laundry</label>
                        <select id="service_id" name="service_id" required class="w-full rounded-2xl border-slate-200 bg-white/60 px-4 py-3.5 text-sm font-medium text-slate-800 focus:border-guava-pinkdark focus:ring-guava-pinkdark shadow-sm transition">
                            <option value="" data-price="0" data-unit="Unit">-- Pilih Layanan --</option>
                            @foreach($services as $svc)
                                <option value="{{ $svc->id }}" data-price="{{ $svc->price }}" data-unit="{{ $svc->unit }}" {{ old('service_id') == $svc->id ? 'selected' : '' }}>
                                    {{ $svc->service_name }} (Rp {{ number_format($svc->price, 0, ',', '.') }}/{{ $svc->unit }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Weight / Quantities --}}
                    <div>
                        <label for="service_unit" class="block text-sm font-bold text-slate-700 mb-2">Jumlah (<span id="unitLabel">Unit</span>)</label>
                        <input id="service_unit" name="service_unit" type="number" step="0.01" min="0.01" value="{{ old('service_unit') }}" required placeholder="0.00"
                               class="w-full rounded-2xl border-slate-200 bg-white/60 px-4 py-3.5 text-sm font-medium text-slate-800 focus:border-guava-pinkdark focus:ring-guava-pinkdark shadow-sm transition">
                    </div>
                </div>

                {{-- Interactive Price Estimator Panel --}}
                <div class="bg-guava-bg/40 border border-white rounded-[2rem] p-6 flex items-center justify-between shadow-sm cursor-default">
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Estimasi Pembayaran</span>
                        <span class="text-sm font-bold text-slate-500 mt-1 block" id="estimateMath">0 × Rp 0</span>
                    </div>
                    <span class="text-3xl font-black text-guava-pinkdark" id="estimatePrice">Rp 0</span>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    {{-- Payment Method --}}
                    <div>
                        <label for="payment_method" class="block text-sm font-bold text-slate-700 mb-2">Metode Pembayaran</label>
                        <select id="payment_method" name="payment_method" required class="w-full rounded-2xl border-slate-200 bg-white/60 px-4 py-3.5 text-sm font-medium text-slate-800 focus:border-guava-pinkdark focus:ring-guava-pinkdark shadow-sm transition">
                            <option value="Cash" {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>Cash (Tunai)</option>
                            <option value="Transfer" {{ old('payment_method') == 'Transfer' ? 'selected' : '' }}>Transfer Bank</option>
                        </select>
                    </div>

                    {{-- Dynamic Upload: Payment Proof (Hidden by default for Cash) --}}
                    <div id="paymentProofContainer" class="hidden">
                        <label for="payment_proof" class="block text-sm font-bold text-slate-700 mb-2">Bukti Transfer <span class="text-slate-400 font-normal">(Opsional)</span></label>
                        <input id="payment_proof" name="payment_proof" type="file" accept="image/*"
                               class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-guava-pinklight/20 file:text-guava-pinkdark hover:file:bg-guava-pinklight/35 transition file:cursor-pointer cursor-pointer">
                        <p class="text-[10px] text-slate-400 font-semibold mt-1">Format gambar (Max 2MB)</p>
                    </div>
                </div>

                {{-- Clothes Condition Photo --}}
                <div class="border-t border-slate-100 pt-6">
                    <label for="condition_photo" class="block text-sm font-bold text-slate-700 mb-2">Foto Kondisi Baju <span class="text-rose-500">*</span></label>
                    <input id="condition_photo" name="condition_photo" type="file" accept="image/*" required
                           class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-guava-pinklight/20 file:text-guava-pinkdark hover:file:bg-guava-pinklight/35 transition file:cursor-pointer cursor-pointer">
                    <p class="text-[10px] text-slate-400 font-semibold mt-1">Upload minimal 1 foto detail kondisi baju saat diterima sebagai dokumentasi pelindung komplain.</p>
                </div>

                {{-- Action Buttons --}}
                <div class="flex items-center gap-4 pt-4 border-t border-slate-100">
                    <button type="submit" id="submitBtn" class="flex-1 flex items-center justify-center gap-2 bg-gradient-to-r from-guava-red to-guava-gold text-white font-bold py-4 px-6 rounded-2xl shadow-lg shadow-guava-red/20 hover:scale-[1.01] hover:shadow-xl transition-all duration-300">
                        <span id="btnText" class="flex items-center gap-2">
                            Simpan Transaksi
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </span>
                        {{-- Loading Spinner (Hidden by default) --}}
                        <div id="btnSpinner" class="hidden w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Interactive Form Computations JavaScript --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const serviceSelect = document.getElementById('service_id');
            const unitInput = document.getElementById('service_unit');
            const unitLabel = document.getElementById('unitLabel');
            const estimateMath = document.getElementById('estimateMath');
            const estimatePrice = document.getElementById('estimatePrice');
            const paymentMethod = document.getElementById('payment_method');
            const paymentProofContainer = document.getElementById('paymentProofContainer');
            const paymentProofInput = document.getElementById('payment_proof');

            // Initialize Tom Select
            const customerTomSelect = new TomSelect('#customer_id', {
                create: false,
                placeholder: 'Cari nama pelanggan...',
                controlInput: '<input autofocus>',
            });

            const serviceTomSelect = new TomSelect('#service_id', {
                create: false,
                placeholder: 'Cari layanan...',
                controlInput: '<input autofocus>',
            });

            // Format number to IDR currency
            function formatIDR(amount) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    maximumFractionDigits: 0
                }).format(amount);
            }

            // Perform automatic price computations
            function computePrice() {
                const val = serviceSelect.value;
                const selectedOption = serviceSelect.querySelector(`option[value="${val}"]`);
                if (!selectedOption) {
                    unitLabel.textContent = 'Unit';
                    estimateMath.textContent = '0 × Rp 0';
                    estimatePrice.textContent = 'Rp 0';
                    return;
                }
                const price = parseFloat(selectedOption.getAttribute('data-price')) || 0;
                const unit = selectedOption.getAttribute('data-unit') || 'Unit';
                const quantity = parseFloat(unitInput.value) || 0;

                unitLabel.textContent = unit;
                
                const totalPrice = price * quantity;
                
                estimateMath.textContent = `${quantity} ${unit} × ${formatIDR(price)}`;
                estimatePrice.textContent = formatIDR(totalPrice);
            }

            // Payment proof visibility toggle
            function togglePaymentProof() {
                if (paymentMethod.value === 'Transfer') {
                    paymentProofContainer.classList.remove('hidden');
                } else {
                    paymentProofContainer.classList.add('hidden');
                }
            }

            // Attach event listeners
            serviceTomSelect.on('change', computePrice);
            unitInput.addEventListener('input', computePrice);
            paymentMethod.addEventListener('change', togglePaymentProof);

            // Init values on load
            computePrice();
            togglePaymentProof();
        });

        // Show spinner on submit button
        function showSpinner() {
            const submitBtn = document.getElementById('submitBtn');
            if (submitBtn) submitBtn.disabled = true;
            
            const form = document.querySelector('form');
            if (form) {
                form.classList.add('pointer-events-none', 'opacity-60');
            }
            
            document.getElementById('btnText').classList.add('hidden');
            document.getElementById('btnSpinner').classList.remove('hidden');
        }
    </script>
</x-app-layout>
