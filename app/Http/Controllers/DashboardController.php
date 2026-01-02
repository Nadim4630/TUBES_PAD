<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\TransaksiMasuk;
use App\Models\TransaksiKeluar;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        $totalStok = Barang::sum('stok');
        $lowStock = Barang::whereColumn('stok', '<', 'stok_min')->count();
        $masukHariIni = TransaksiMasuk::whereDate('tanggal', now()->toDateString())->sum('jumlah');
        $keluarHariIni = TransaksiKeluar::whereDate('tanggal', now()->toDateString())->sum('jumlah');

        return view('dashboard.index', compact('totalBarang', 'totalStok', 'lowStock', 'masukHariIni', 'keluarHariIni'));
    }
}
