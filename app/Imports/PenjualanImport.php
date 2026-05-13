<?php

namespace App\Imports;

use App\Models\RawPenjualan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PenjualanImport implements ToModel, WithHeadingRow
{
    /**
     * Import data mentah ke staging table (raw_penjualans).
     * Data cleaning akan dilakukan via SQL di SqlDataCleaningService.
     */
    public function model(array $row)
    {
        return new RawPenjualan([
            'tanggal'  => $row['tanggal'] ?? null,
            'produk'   => $row['produk'] ?? null,
            'kategori' => $row['kategori'] ?? null,
            'jumlah'   => $row['jumlah'] ?? null,
            'harga'    => $row['harga'] ?? null,
        ]);
    }
}