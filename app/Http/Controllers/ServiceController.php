<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of services with quick search.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Service::query();

        if ($search) {
            $query->where('service_name', 'like', "%{$search}%")
                  ->orWhere('unit', 'like', "%{$search}%")
                  ->orWhere('price', 'like', "%{$search}%");
        }

        $services = $query->latest()->paginate(10)->withQueryString();

        return view('services.index', compact('services', 'search'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create()
    {
        return view('services.create');
    }

    /**
     * Store a newly created service in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_name' => 'required|string|max:20',
            'price' => 'required|numeric|min:0',
            'unit' => 'required|in:Kg,Pcs',
        ], [
            'service_name.required' => 'Nama layanan wajib diisi.',
            'service_name.max' => 'Nama layanan maksimal 20 karakter.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'unit.required' => 'Satuan unit wajib dipilih.',
        ]);

        Service::create($request->all());

        return redirect()->route('services.index')->with('success', 'Layanan baru berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    /**
     * Update the specified service in storage.
     */
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'service_name' => 'required|string|max:20',
            'price' => 'required|numeric|min:0',
            'unit' => 'required|in:Kg,Pcs',
        ], [
            'service_name.required' => 'Nama layanan wajib diisi.',
            'service_name.max' => 'Nama layanan maksimal 20 karakter.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'unit.required' => 'Satuan unit wajib dipilih.',
        ]);

        $service->update($request->all());

        return redirect()->route('services.index')->with('success', 'Data layanan berhasil diperbarui!');
    }

    /**
     * Remove the specified service from storage.
     */
    public function destroy(Service $service)
    {
        if (Service::count() <= 1) {
            return redirect()->route('services.index')->with('error', 'Layanan tidak dapat dihapus! Sistem minimal harus memiliki 1 layanan aktif.');
        }

        $service->delete();

        return redirect()->route('services.index')->with('success', 'Layanan berhasil dihapus dari master data!');
    }
}
