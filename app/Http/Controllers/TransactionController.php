<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    /**
     * Display a listing of the transactions with quick search.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Transaction::with(['customer.user', 'service', 'admin', 'images']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_code', 'like', "%{$search}%")
                  ->orWhereHas('customer.user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('phone', 'like', "%{$search}%");
                  });
            });
        }

        $transactions = $query->latest()->paginate(10)->withQueryString();

        return view('transactions.index', compact('transactions', 'search'));
    }

    /**
     * Show the form for creating a new transaction.
     */
    public function create()
    {
        $customers = Customer::with('user')->get();
        $services = Service::all();
        
        return view('transactions.create', compact('customers', 'services'));
    }

    /**
     * Store a newly created transaction in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'service_id' => 'required|exists:services,id',
            'service_unit' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:Cash,Transfer',
            'payment_proof' => 'nullable|image|max:2048',
            'condition_photo' => 'required|image|max:2048', // "Foto Kondisi Baju" is mandatory
        ], [
            'customer_id.required' => 'Pelanggan harus dipilih.',
            'service_id.required' => 'Layanan harus dipilih.',
            'service_unit.required' => 'Jumlah unit (Kg/Pcs) harus diisi.',
            'service_unit.numeric' => 'Jumlah unit harus berupa angka.',
            'payment_proof.image' => 'Bukti transfer harus berupa file gambar.',
            'condition_photo.required' => 'Foto kondisi baju wajib diunggah untuk mencegah komplain.',
            'condition_photo.image' => 'Foto kondisi baju harus berupa file gambar.',
        ]);

        $service = Service::findOrFail($request->service_id);
        $totalPrice = $request->service_unit * $service->price;

        // Generate Invoice Code (GW-YYYYMMDD-XXXX)
        $dateStr = Carbon::now()->format('Ymd');
        $lastTrxToday = Transaction::whereDate('created_at', Carbon::today())->count();
        $invoiceCode = 'GW-' . $dateStr . '-' . str_pad($lastTrxToday + 1, 4, '0', STR_PAD_LEFT);

        // Upload Payment Proof
        $paymentProofPath = null;
        $paymentProofUrl = null;
        if ($request->payment_method === 'Transfer' && $request->hasFile('payment_proof')) {
            $paymentProofPath = $request->file('payment_proof')->store('payments', 'public');
            $paymentProofUrl = url('storage/' . $paymentProofPath);
        }

        // Upload Clothes Condition Photo
        $conditionPhotoPath = null;
        if ($request->hasFile('condition_photo')) {
            $conditionPhotoPath = $request->file('condition_photo')->store('conditions', 'public');
        }

        // Set payment status based on cash or transfer upload
        $paymentStatus = 'pending';
        $paidAt = null;
        if ($request->payment_method === 'Cash') {
            $paymentStatus = 'paid';
            $paidAt = Carbon::now();
        }

        $transaction = Transaction::create([
            'invoice_code' => $invoiceCode,
            'admin_id' => auth()->id(),
            'customer_id' => $request->customer_id,
            'service_id' => $request->service_id,
            'service_unit' => $request->service_unit,
            'total_price' => $totalPrice,
            'payment_method' => $request->payment_method,
            'payment_proof' => $paymentProofPath,
            'payment_proof_url' => $paymentProofUrl,
            'condition_photo' => $conditionPhotoPath,
            'status' => 'antrian',
            'payment_status' => $paymentStatus,
            'paid_at' => $paidAt,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaksi ' . $invoiceCode . ' berhasil dibuat!');
    }

    /**
     * Update the operational status of a laundry transaction.
     */
    public function updateStatus(Request $request, Transaction $transaction)
    {
        $request->validate([
            'status' => 'required|in:antrian,dicuci,disetrika,siap diambil,diambil'
        ]);

        $transaction->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Status transaksi ' . $transaction->invoice_code . ' berhasil diperbarui ke: ' . ucfirst($request->status));
    }

    /**
     * Update the payment status of a transaction (pending / paid).
     */
    public function updatePaymentStatus(Request $request, Transaction $transaction)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,paid',
            'payment_proof'  => 'nullable|image|max:2048',
        ], [
            'payment_proof.image' => 'Bukti transfer harus berupa file gambar.',
        ]);

        $data = ['payment_status' => $request->payment_status];

        if ($request->hasFile('payment_proof')) {
            if ($transaction->payment_proof) {
                Storage::disk('public')->delete($transaction->payment_proof);
            }
            $path = $request->file('payment_proof')->store('payments', 'public');
            $data['payment_proof'] = $path;
            $data['payment_proof_url'] = url('storage/' . $path);
        }

        if ($request->payment_status === 'paid') {
            if (!$transaction->paid_at) {
                $data['paid_at'] = Carbon::now();
            }
        } else {
            $data['paid_at'] = null;
        }

        $transaction->update($data);

        $label = $request->payment_status === 'paid' ? 'Lunas' : 'Belum Bayar';
        return redirect()->back()->with('success', 'Status pembayaran ' . $transaction->invoice_code . ' diperbarui ke: ' . $label);
    }

    /**
     * Upload condition photos (before / after) for a transaction — admin only.
     */
    public function uploadConditionPhotos(Request $request, Transaction $transaction)
    {
        $request->validate([
            'before' => 'nullable|image|max:5120',
            'after'  => 'nullable|image|max:5120',
        ], [
            'before.image' => 'File sebelum harus berupa gambar.',
            'after.image'  => 'File sesudah harus berupa gambar.',
        ]);

        if ($request->hasFile('before')) {
            $path = $request->file('before')->store('conditions', 'public');
            $url  = url('storage/' . $path);
            $transaction->images()->updateOrCreate(
                ['image_type' => 'before'],
                ['url' => $url]
            );
        }

        if ($request->hasFile('after')) {
            $path = $request->file('after')->store('conditions', 'public');
            $url  = url('storage/' . $path);
            $transaction->images()->updateOrCreate(
                ['image_type' => 'after'],
                ['url' => $url]
            );
        }

        return redirect()->back()->with('success', 'Foto kondisi pakaian untuk ' . $transaction->invoice_code . ' berhasil diunggah!');
    }

    /**
     * Print a simple printer-friendly receipt page.
     */
    public function printReceipt(Transaction $transaction)
    {
        $transaction->load(['customer.user', 'service', 'admin']);
        return view('transactions.receipt', compact('transaction'));
    }
}
