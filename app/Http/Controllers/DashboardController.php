<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Imports\PenjualanImport;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalPenjualan = Penjualan::sum('total');
        $totalTransaksi = Penjualan::count();
        $totalProduk = Penjualan::distinct('produk')->count('produk');
        $totalKategori = Penjualan::distinct('kategori')->count('kategori');

        $trenPenjualan = Penjualan::selectRaw('DATE_FORMAT(tanggal, "%Y-%m") as bulan, SUM(total) as revenue')
            ->groupBy('bulan')->orderBy('bulan')->get();

        $penjualanProduk = Penjualan::selectRaw('produk, kategori, SUM(jumlah) as total_terjual')
            ->groupBy('produk', 'kategori')->orderByDesc('total_terjual')->limit(10)->get();

        $kategoriBulanan = Penjualan::selectRaw('kategori, SUM(total) as revenue')
            ->groupBy('kategori')->orderByDesc('revenue')->get();

        $persentaseKategori = Penjualan::selectRaw('kategori, COUNT(id) as jumlah_transaksi')
            ->groupBy('kategori')->get();

            $penjualanMingguan = Penjualan::selectRaw('
                YEARWEEK(tanggal, 1) as minggu, 
                produk, 
                SUM(jumlah) as qty_terjual, 
                SUM(total) as revenue
            ')
            ->groupBy('minggu', 'produk')
            ->orderBy('minggu', 'desc')
            ->orderBy('revenue', 'desc')
            ->get();

        $kategoriPerBulan = Penjualan::selectRaw('
                DATE_FORMAT(tanggal, "%Y-%m") as bulan, 
                kategori, 
                SUM(jumlah) as qty_terjual,
                SUM(total) as revenue
            ')
            ->groupBy('bulan', 'kategori')
            ->orderBy('bulan', 'desc')
            ->orderBy('revenue', 'desc')
            ->get();

        $produkTerlaris = $penjualanProduk->first();
        $bulanTerbaik = $trenPenjualan->sortByDesc('revenue')->first();
        $kategoriDominan = $persentaseKategori->sortByDesc('jumlah_transaksi')->first();

        $sort = $request->query('sort', 'tanggal'); 
        $direction = $request->query('direction', 'desc'); 
        
        $allowedSorts = ['id', 'tanggal', 'produk', 'kategori', 'jumlah', 'harga', 'total'];
        
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'tanggal';
        }
        
        if (!in_array($direction, ['asc', 'desc'])) {
            $direction = 'desc';
        }

        $tabelPenjualan = Penjualan::orderBy($sort, $direction)->get();

        return view('dashboard', compact(
            'totalPenjualan', 'totalTransaksi', 'totalProduk', 'totalKategori',
            'trenPenjualan', 'penjualanProduk', 'kategoriBulanan', 'persentaseKategori',
            'produkTerlaris', 'bulanTerbaik', 'kategoriDominan', 'penjualanMingguan', 'kategoriPerBulan',
            'tabelPenjualan', 'sort', 'direction'
        ));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv'
        ]);

        // Import data mentah ke staging table (raw_penjualans)
        Excel::import(new PenjualanImport(), $request->file('file_excel'));

        return redirect()->route('dashboard')->with('success', "Data mentah berhasil diimport! Silakan jalankan file data_cleaning.sql secara manual di database Anda untuk membersihkannya.");
    }
}