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
        // Tabel Utama (Menggantikan fungsi Transaction)
        // Kita beri nama 'tarif_penjualan' sesuai permintaan
        Schema::create('tarif_penjualan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique(); // ID Transaksi (INV/DKP/...)
            $table->string('nama_pembayar'); // Nama Pembayar
            $table->string('identitas_pembayar')->nullable(); // NIK / NPWP
            $table->text('alamat_pembayar'); // Alamat Lengkap
            $table->decimal('total_bayar', 15, 2); // Total Nominal
            $table->string('metode_pembayaran')->nullable(); // Bank Maluku, BRI, dll
            $table->string('status')->default('pending'); // Status Pembayaran
            $table->timestamp('tanggal_bayar')->nullable();
            $table->timestamps();
        });

        // Tabel Rincian (Item yang dibeli dalam tarif penjualan tersebut)
        Schema::create('tarif_penjualan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tarif_penjualan_id')
                  ->constrained('tarif_penjualan')
                  ->onDelete('cascade');
            $table->string('uraian_layanan'); // Nama Item/Layanan
            $table->decimal('harga_satuan', 15, 2); 
            $table->integer('volume'); // Jumlah
            $table->decimal('subtotal', 15, 2); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
   
        Schema::dropIfExists('tarif_penjualan_items');
        Schema::dropIfExists('tarif_penjualan');
    }
};
