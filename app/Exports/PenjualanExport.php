<?php

namespace App\Exports;

use App\Models\Penjualan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PenjualanExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Penjualan::select('id', 'tanggal', 'produk', 'kategori', 'jumlah', 'harga', 'total')->get();
    }

    public function headings(): array
    {
        return ['ID', 'Tanggal', 'Produk', 'Kategori', 'Jumlah', 'Harga (Rp)', 'Total (Rp)'];
    }
}