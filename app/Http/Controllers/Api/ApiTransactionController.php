<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ApiTransactionController extends Controller
{
    /**
     * Store a newly created transaction via API.
     */
    public function storeTransaction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'service_id' => 'required|exists:services,id',
            'service_unit' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,transfer',
            'payment_proof' => 'nullable|image|max:2048',
            'condition_photo' => 'required|image|max:2048', // Foto kondisi baju is mandatory
        ], [
            'customer_id.required' => 'customer_id wajib diisi.',
            'service_id.required' => 'service_id wajib diisi.',
            'service_unit.required' => 'service_unit (kapasitas/berat) wajib diisi.',
            'payment_method.required' => 'payment_method wajib diisi (cash/transfer).',
            'condition_photo.required' => 'Foto kondisi baju (condition_photo) wajib diunggah.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi pembuatan transaksi gagal.',
                'errors' => $validator->errors()
            ], 422);
        }
    
        $service = Service::findOrFail($request->service_id);
        $totalPrice = $request->service_unit * $service->price;

        // Generate Invoice Code (GW-YYYYMMDD-XXXX)
        $dateStr = Carbon::now()->format('Ymd');
        $lastTrxToday = Transaction::whereDate('created_at', Carbon::today())->count();
        $invoiceCode = 'GW-' . $dateStr . '-' . str_pad($lastTrxToday + 1, 4, '0', STR_PAD_LEFT);

        // Upload files
        $paymentProofPath = null;
        if ($request->payment_method === 'transfer' && $request->hasFile('payment_proof')) {
            $paymentProofPath = $request->file('payment_proof')->store('payments', 'public');
        }

        $conditionPhotoPath = null;
        if ($request->hasFile('condition_photo')) {
            $conditionPhotoPath = $request->file('condition_photo')->store('conditions', 'public');
        }

        // Set payment status based on cash or transfer
        $paymentStatus = 'pending';
        $paidAt = null;
        if ($request->payment_method === 'cash') {
            $paymentStatus = 'paid';
            $paidAt = Carbon::now();
        }

        $transaction = Transaction::create([
            'invoice_code' => $invoiceCode,
            'admin_id' => auth()->id(), // Admin session token
            'customer_id' => $request->customer_id,
            'service_id' => $request->service_id,
            'service_unit' => $request->service_unit,
            'total_price' => $totalPrice,
            'payment_method' => $request->payment_method,
            'payment_proof' => $paymentProofPath,
            'condition_photo' => $conditionPhotoPath,
            'status' => 'antrian',
            'payment_status' => $paymentStatus,
            'paid_at' => $paidAt,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Transaksi ' . $invoiceCode . ' berhasil dibuat.',
            'data' => $transaction
        ], 218);
    }

    /**
     * Update the operational status of a transaction via API.
     */
    public function updateStatus(Request $request, $id)
    {
        $transaction = Transaction::find($id);
        if (!$transaction) {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaksi tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:antrian,dicuci,disetrika,siap diambil,diambil'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Status tidak valid.',
                'errors' => $validator->errors()
            ], 422);
        }

        $transaction->update([
            'status' => $request->status
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Status transaksi ' . $transaction->invoice_code . ' berhasil diperbarui ke: ' . $request->status,
            'data' => $transaction
        ]);
    }

    /**
     * Mark a pending transaction as paid.
     */
    public function markAsPaid($id)
    {
        $transaction = Transaction::find($id);
        if (!$transaction) {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaksi tidak ditemukan.'
            ], 404);
        }

        $transaction->update([
            'payment_status' => 'paid',
            'paid_at' => Carbon::now()
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Pembayaran dikonfirmasi LUNAS.',
            'data' => $transaction
        ]);
    }

    /**
     * Get dashboard stats and transaction frequency graph reporting data.
     */
    public function getDashboardStats()
    {
        // 1. Total Revenue from paid transactions
        $totalRevenue = Transaction::where('payment_status', 'paid')->sum('total_price');

        // 2. Total Orders
        $totalOrders = Transaction::count();

        // 3. Transactions group by status
        $statusCounts = Transaction::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        // 4. Daily Transaction Frequency (Latest 7 days)
        $dailyFrequency = Transaction::select(DB::raw("DATE(created_at) as date"), DB::raw("count(*) as total"))
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // 5. Monthly Transaction Frequency
        $monthlyFrequency = Transaction::select(DB::raw("strftime('%m', created_at) as month"), DB::raw("count(*) as total"))
            ->groupBy('month')
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Data statistik berhasil dimuat.',
            'data' => [
                'total_revenue' => $totalRevenue,
                'total_orders' => $totalOrders,
                'status_distribution' => $statusCounts,
                'daily_frequency' => $dailyFrequency,
                'monthly_frequency' => $monthlyFrequency
            ]
        ]);
    }

    /**
     * Get receipt data for a transaction.
     */
    public function getReceipt($id)
    {
        $transaction = Transaction::with(['customer.user', 'service', 'images'])->find($id);

        if (!$transaction) {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaksi tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $transaction->id,
                'invoice_code' => $transaction->invoice_code,
                'customer_name' => ($transaction->customer && $transaction->customer->user) ? $transaction->customer->user->name : 'Walk-in',
                'service_name' => $transaction->service ? $transaction->service->name : '-',
                'service_unit' => $transaction->service_unit,
                'total_price' => $transaction->total_price,
                'status' => $transaction->status,
                'payment_method' => $transaction->payment_method,
                'payment_status' => $transaction->payment_status,
                'payment_proof_url' => $transaction->payment_proof_url,
                'condition_photo_url' => $transaction->condition_photo ? url('storage/' . $transaction->condition_photo) : null,
                'paid_at' => $transaction->paid_at,
                'created_at' => $transaction->created_at,
                'images' => $transaction->images->map(function($img) {
                    return [
                        'type' => $img->image_type,
                        'url' => $img->url
                    ];
                })
            ]
        ]);
    }
}
