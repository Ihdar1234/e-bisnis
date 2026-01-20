<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{
    protected $table = 'detail_penjualan';

    protected $fillable = [
        'penjualan_id',
        'uraian_layanan',
        'volume',
        'harga_satuan',
        'subtotal'
    ];
}
