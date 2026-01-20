<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarifPenjualanItem extends Model
{
protected $table = 'tarif_penjualan_items';

    protected $fillable = [
        'tarif_penjualan_id',
        'uraian_layanan',
        'harga_satuan',
        'volume',
        'subtotal'
    ];
}
