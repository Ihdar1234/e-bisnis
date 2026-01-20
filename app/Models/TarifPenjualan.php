<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarifPenjualan extends Model
{
   protected $table = 'tarif_penjualan'; 
    
    protected $fillable = [
        'kode_transaksi',
        'nama_pembayar',
        'identitas_pembayar',
        'alamat_pembayar',
        'total_bayar',
        'metode_pembayaran',
        'status',
        'tanggal_bayar'
    ];

    // Relasi ke item
    public function items(): HasMany
    {
        return $this->hasMany(TarifPenjualanItem::class, 'tarif_penjualan_id');
    }
}
