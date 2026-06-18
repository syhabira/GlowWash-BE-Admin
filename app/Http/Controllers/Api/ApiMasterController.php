<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ApiMasterController extends Controller
{
    // ==========================================
    // SERVICES CRUD API
    // ==========================================

    public function listServices()
    {
        $services = Service::latest()->get();
        return response()->json([
            'status' => 'success',
            'message' => 'Daftar layanan berhasil dimuat.',
            'data' => $services
        ]);
    }

    public function storeService(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'service_name' => 'required|string|max:20',
            'price' => 'required|numeric|min:0',
            'unit' => 'required|in:Kg,Pcs',
        ], [
            'service_name.required' => 'Nama layanan wajib diisi.',
            'service_name.max' => 'Nama layanan maksimal 20 karakter.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'unit.required' => 'Satuan unit wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi input layanan gagal.',
                'errors' => $validator->errors()
            ], 422);
        }

        $service = Service::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Layanan ' . $service->service_name . ' berhasil dibuat.',
            'data' => $service
        ], 218);
    }

    public function showService($id)
    {
        $service = Service::find($id);
        if (!$service) {
            return response()->json([
                'status' => 'error',
                'message' => 'Layanan tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $service
        ]);
    }

    public function updateService(Request $request, $id)
    {
        $service = Service::find($id);
        if (!$service) {
            return response()->json([
                'status' => 'error',
                'message' => 'Layanan tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'service_name' => 'sometimes|required|string|max:20',
            'price' => 'sometimes|required|numeric|min:0',
            'unit' => 'sometimes|required|in:Kg,Pcs',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi input layanan gagal.',
                'errors' => $validator->errors()
            ], 422);
        }

        $service->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Layanan berhasil diperbarui.',
            'data' => $service
        ]);
    }

    public function destroyService($id)
    {
        $service = Service::find($id);
        if (!$service) {
            return response()->json([
                'status' => 'error',
                'message' => 'Layanan tidak ditemukan.'
            ], 404);
        }

        if (Service::count() <= 1) {
            return response()->json([
                'status' => 'error',
                'message' => 'Layanan tidak dapat dihapus! Sistem minimal harus memiliki 1 layanan aktif.'
            ], 400);
        }

        $service->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Layanan berhasil dihapus.'
        ]);
    }

    // ==========================================
    // CUSTOMERS CRUD API
    // ==========================================

    public function listCustomers()
    {
        $customers = Customer::with('user')->latest()->get();
        return response()->json([
            'status' => 'success',
            'message' => 'Daftar pelanggan berhasil dimuat.',
            'data' => $customers
        ]);
    }

    public function storeCustomer(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'phone' => 'required|string|max:15',
            'address' => 'required|string',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'address.required' => 'Alamat wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi input pelanggan gagal.',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer',
        ]);

        // Booted event di User model secara otomatis membuat Customer. Kita tinggal update detailnya.
        $customer = $user->customer;
        $customer->update([
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Pelanggan berhasil didaftarkan.',
            'data' => $customer->load('user')
        ], 218);
    }

    public function showCustomer($id)
    {
        $customer = Customer::with('user')->find($id);
        if (!$customer) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pelanggan tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $customer
        ]);
    }

    public function updateCustomer(Request $request, $id)
    {
        $customer = Customer::find($id);
        if (!$customer) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pelanggan tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $customer->user_id,
            'phone' => 'sometimes|required|string|max:15',
            'address' => 'sometimes|required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi pembaruan pelanggan gagal.',
                'errors' => $validator->errors()
            ], 422);
        }

        if ($request->has('name') || $request->has('email')) {
            $customer->user->update($request->only('name', 'email'));
        }

        $customer->update($request->only('phone', 'address'));

        return response()->json([
            'status' => 'success',
            'message' => 'Data pelanggan berhasil diperbarui.',
            'data' => $customer->load('user')
        ]);
    }

    public function destroyCustomer($id)
    {
        $customer = Customer::find($id);
        if (!$customer) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pelanggan tidak ditemukan.'
            ], 404);
        }

        // Hapus user yang secara otomatis men-cascade hapus customer
        $customer->user->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Pelanggan berhasil dihapus.'
        ]);
    }
}
