<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TransaksiMasuk;
use App\Models\TransaksiKeluar;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->input('start_date', now()->startOfMonth()->toDateString());
        $end = $request->input('end_date', now()->toDateString());
        $type = $request->input('type');

        $masuk = collect();
        $keluar = collect();

        if (!$type || $type === 'masuk') {
            $masuk = TransaksiMasuk::with('barang')
                ->whereBetween('tanggal', [$start, $end])
                ->orderByDesc('tanggal')
                ->get();
        }
        if (!$type || $type === 'keluar') {
            $keluar = TransaksiKeluar::with('barang')
                ->whereBetween('tanggal', [$start, $end])
                ->orderByDesc('tanggal')
                ->get();
        }

        return view('laporan.index', compact('masuk', 'keluar', 'start', 'end', 'type'));
    }
}
