<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Exports\PenjualanExport;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class ExportController extends Controller
{
    public function excel()
    {
        return Excel::download(new PenjualanExport, 'Laporan_Penjualan_Analitik.xlsx');
    }

    public function pdf()
    {
        $data = Penjualan::orderBy('tanggal', 'desc')->get();
        $pdf = PDF::loadView('exports.penjualan_pdf', compact('data'));
        return $pdf->download('Laporan_Penjualan_Analitik.pdf');
    }
}