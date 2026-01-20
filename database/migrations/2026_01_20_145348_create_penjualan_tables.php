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
        // Tabel Utama: Penjualan
        Schema::create('penjualan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique(); // Contoh: INV/DKP/2026...
            $table->string('nama_pembayar');
            $table->string('nik_npwp')->nullable();
            $table->text('alamat_lengkap');
            $table->decimal('total_bayar', 15, 2);
            $table->string('metode_pembayaran')->nullable(); // Virtual Account / QRIS
            $table->string('status')->default('pending'); // pending, lunas
            $table->timestamp('tanggal_bayar')->useCurrent();
            $table->timestamps();
        });

        // Tabel Rincian: Detail Penjualan
        Schema::create('detail_penjualan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penjualan_id')->constrained('penjualan')->onDelete('cascade');
            $table->string('uraian_layanan'); // Nama layanan/barang
            $table->integer('volume');
            $table->decimal('harga_satuan', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_penjualan');
        Schema::dropIfExists('penjualan');
    }
};
