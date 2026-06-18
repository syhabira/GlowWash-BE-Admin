<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_code')->unique(); // Kode invoice unik
            
            // FOREIGN KEYS (Relasi)
            $table->foreignId('admin_id')->constrained('users')->onDelete('cascade'); // Relasi ke petugas/admin
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade'); // Relasi ke pelanggan
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade'); // Relasi ke layanan laundry
            
            // INPUT DATA & PERHITUNGAN
            $table->decimal('service_unit', 10, 2); // Input jumlah (Kg/Pcs)
            $table->decimal('total_price', 12, 2); // Total harga yang harus dibayar
            
            // PEMBAYARAN
            $table->enum('payment_method', ['Cash', 'Transfer']); 
            $table->string('payment_proof')->nullable(); // Bukti transfer (opsional, diisi jika transfer)
            
            // STATUS OPERASIONAL LAUNDRY
            $table->enum('status', ['antrian', 'dicuci', 'disetrika', 'siap diambil', 'diambil'])->default('antrian');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};