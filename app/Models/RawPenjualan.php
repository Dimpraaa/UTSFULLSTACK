<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RawPenjualan extends Model
{
    protected $table = 'raw_penjualans';

    protected $fillable = [
        'tanggal',
        'produk',
        'kategori',
        'jumlah',
        'harga',
    ];
}
