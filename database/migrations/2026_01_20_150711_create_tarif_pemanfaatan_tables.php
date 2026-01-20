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
        // Tabel Utama: Tarif Pemanfaatan
        Schema::create('tarif_pemanfaatan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique(); // Contoh: INV/DKP/2026...
            $table->string('nama_pembayar');
            $table->string('identitas_pembayar')->nullable(); // NIK atau NPWP
            $table->text('alamat_pembayar');
            $table->decimal('total_bayar', 15, 2);
            $table->string('metode_pembayaran')->nullable(); // VA Bank Maluku, QRIS, dll
            $table->string('status')->default('pending'); // pending, lunas
            $table->timestamp('tanggal_bayar')->useCurrent();
            $table->timestamps();
        });

        // Tabel Rincian: Detail Item Pemanfaatan
        Schema::create('tarif_pemanfaatan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tarif_pemanfaatan_id')
                  ->constrained('tarif_pemanfaatan')
                  ->onDelete('cascade');
            $table->string('uraian_layanan'); // Nama layanan/barang
            $table->integer('volume');
            $table->decimal('harga_satuan', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarif_pemanfaatan_items');
        Schema::dropIfExists('tarif_pemanfaatan');
    }
};
