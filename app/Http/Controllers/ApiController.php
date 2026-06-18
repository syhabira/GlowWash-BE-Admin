<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ApiController extends Controller
{
    /**
     * Handle mobile app login for customers.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi input gagal.',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Email atau password salah.'
            ], 401);
        }

        // Pastikan role-nya adalah customer
        if ($user->role !== 'customer') {
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak. Endpoint ini khusus untuk Customer.'
            ], 403);
        }

        // Ambil data profil customer
        $customer = $user->customer;
        if (!$customer) {
            // Backup fallback jika profile belum terbuat (misal karena data seeder lama)
            $customer = $user->customer()->create([
                'phone' => '',
                'address' => '',
            ]);
        }

        // Generate Sanctum Token
        $token = $user->createToken('mobile-app-token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil.',
            'data' => [
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'profile_picture_url' => $user->profile_picture_url,
                ],
                'customer' => [
                    'id' => $customer->id,
                    'phone' => $customer->phone,
                    'address' => $customer->address,
                ]
            ]
        ], 200);
    }

    /**
     * Get real-time laundry progress list for the logged-in customer.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function statusLaundry(Request $request)
    {
        $user = $request->user();
        
        $customer = $user->customer;
        if (!$customer) {
            return response()->json([
                'status' => 'error',
                'message' => 'Profil customer tidak ditemukan untuk user ini.'
            ], 404);
        }

        // Fetch transactions for this customer
        $transactions = Transaction::where('customer_id', $customer->id)
            ->with(['service', 'admin', 'images'])
            ->latest()
            ->get()
            ->map(function ($trx) {
                return [
                    'id' => $trx->id,
                    'invoice_code' => $trx->invoice_code,
                    'service_name' => $trx->service->service_name ?? 'Layanan Tidak Diketahui',
                    'service_unit' => $trx->service_unit,
                    'unit' => $trx->service->unit ?? 'Kg',
                    'total_price' => $trx->total_price,
                    'status' => $trx->status,
                    'payment_method' => $trx->payment_method,
                    'payment_status' => $trx->payment_status,
                    'payment_proof_url' => $trx->payment_proof_url 
                        ?? ($trx->payment_proof ? url('storage/' . $trx->payment_proof) : null),
                    'condition_photo_url' => $trx->condition_photo ? url('storage/' . $trx->condition_photo) : null,
                    'paid_at' => $trx->paid_at ? $trx->paid_at->toIso8601String() : null,
                    'created_at' => $trx->created_at->toIso8601String(),
                    'images' => $trx->images->map(function ($img) {
                        return [
                            'image_type' => $img->image_type,
                            'url' => $img->url,
                        ];
                    }),
                ];
            });

        return response()->json([
            'status' => 'success',
            'message' => 'Status laundry berhasil dimuat.',
            'data' => $transactions
        ], 200);
    }

    /**
     * Handle logout and revoke the current Sanctum token.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Logout berhasil.'
        ]);
    }

    /**
     * Get details of the currently authenticated user.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function userProfile(Request $request)
    {
        $user = $request->user();
        $customer = $user->customer;
        
        return response()->json([
            'status' => 'success',
            'message' => 'Data profil berhasil diambil.',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'profile_picture_url' => $user->profile_picture_url,
                ],
                'customer' => $customer ? [
                    'id' => $customer->id,
                    'phone' => $customer->phone,
                    'address' => $customer->address,
                ] : null
            ]
        ]);
    }
}
