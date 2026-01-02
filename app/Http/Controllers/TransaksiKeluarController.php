<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TransaksiKeluar;
use App\Models\Barang;
use Illuminate\Support\Facades\DB;

class TransaksiKeluarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = TransaksiKeluar::with('barang')->orderByDesc('tanggal')->paginate(10);
        return view('keluar.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barangs = Barang::orderBy('nama')->get();
        return view('keluar.create', compact('barangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'tanggal' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'penerima' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $barang = Barang::findOrFail($data['barang_id']);
        if ($barang->stok < $data['jumlah']) {
            return back()->withErrors(['jumlah' => 'Stok tidak mencukupi'])->withInput();
        }

        DB::transaction(function () use ($data) {
            TransaksiKeluar::create($data);
            Barang::where('id', $data['barang_id'])->decrement('stok', $data['jumlah']);
        });

        return redirect()->route('keluar.index')->with('status', 'Transaksi keluar tersimpan dan stok diperbarui');
    }
}
