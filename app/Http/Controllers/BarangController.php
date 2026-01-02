<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Barang::orderBy('nama')->paginate(10);
        return view('barang.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|string|max:50|unique:barangs,kode',
            'nama' => 'required|string|max:255',
            'satuan' => 'nullable|string|max:50',
            'rak' => 'nullable|string|max:50',
            'stok' => 'nullable|integer|min:0',
            'stok_min' => 'nullable|integer|min:0',
        ]);
        $data['stok'] = $data['stok'] ?? 0;
        $data['stok_min'] = $data['stok_min'] ?? 0;

        Barang::create($data);
        return redirect()->route('barang.index')->with('status', 'Barang berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $barang = Barang::findOrFail($id);
        $data = $request->validate([
            'kode' => 'required|string|max:50|unique:barangs,kode,' . $barang->id,
            'nama' => 'required|string|max:255',
            'satuan' => 'nullable|string|max:50',
            'rak' => 'nullable|string|max:50',
            'stok' => 'nullable|integer|min:0',
            'stok_min' => 'nullable|integer|min:0',
        ]);
        $barang->update($data);
        return redirect()->route('barang.index')->with('status', 'Barang berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();
        return redirect()->route('barang.index')->with('status', 'Barang dihapus');
    }
}
