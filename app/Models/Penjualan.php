<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
  protected $table = 'penjualan';

    protected $fillable = [
        'kode_transaksi',
        'nama_pembayar',
        'nik_npwp',
        'alamat_lengkap',
        'total_bayar',
        'metode_pembayaran',
        'status',
        'tanggal_bayar'
    ];

    public function detail(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class, 'penjualan_id');
    }
}
