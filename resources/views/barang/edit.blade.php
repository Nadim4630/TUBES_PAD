@extends('layout.app')

@section('content')
    <div class="mb-6">
        <a href="{{ route('barang.index') }}" class="flex items-center gap-1" style="color: var(--text-secondary); font-size: 0.875rem; text-decoration: none;">
            <span class="material-symbols-outlined" style="font-size: 18px;">arrow_back</span>
            Kembali ke Daftar Barang
        </a>
        <h2 class="mt-2" style="font-weight: 700; font-size: 1.5rem; color: var(--text-primary);">Edit Barang</h2>
    </div>

    <div class="card" style="max-width: 720px; margin: 0 auto;">
        <form action="{{ route('barang.update', $barang->id) }}" method="POST">
            @csrf
            @method('PUT')
            @if ($errors->any())
                <div style="background-color: #fef2f2; color: #ef4444; padding: 0.75rem; border-radius: 0.375rem; margin-bottom: 1rem;">
                    {{ $errors->first() }}
                </div>
            @endif
            <div class="grid grid-cols-2 gap-6">
                <div class="input-group">
                    <label for="kode_barang" style="margin-bottom: 0.5rem; display: block; font-weight: 500; color: var(--text-primary);">Kode Barang</label>
                    <input type="text" id="kode_barang" name="kode" class="form-control" value="{{ old('kode', $barang->kode) }}" required autofocus>
                </div>
                
                <div class="input-group">
                    <label for="nama_barang" style="margin-bottom: 0.5rem; display: block; font-weight: 500; color: var(--text-primary);">Nama Barang</label>
                    <input type="text" id="nama_barang" name="nama" class="form-control" value="{{ old('nama', $barang->nama) }}" required>
                </div>

                <div class="input-group">
                    <label for="satuan" style="margin-bottom: 0.5rem; display: block; font-weight: 500; color: var(--text-primary);">Satuan</label>
                    <input type="text" id="satuan" name="satuan" class="form-control" value="{{ old('satuan', $barang->satuan) }}" required>
                </div>

                <div class="input-group">
                    <label for="lokasi_rak" style="margin-bottom: 0.5rem; display: block; font-weight: 500; color: var(--text-primary);">Lokasi Rak</label>
                    <input type="text" id="lokasi_rak" name="rak" class="form-control" value="{{ old('rak', $barang->rak) }}" placeholder="Contoh: A-01">
                </div>

                <div class="input-group">
                    <label for="stok_awal" style="margin-bottom: 0.5rem; display: block; font-weight: 500; color: var(--text-primary);">Stok</label>
                    <input type="number" id="stok_awal" name="stok" class="form-control" value="{{ old('stok', $barang->stok) }}" min="0" step="1">
                </div>

                <div class="input-group">
                    <label for="stok_min" style="margin-bottom: 0.5rem; display: block; font-weight: 500; color: var(--text-primary);">Stok Minimum</label>
                    <input type="number" id="stok_min" name="stok_min" class="form-control" value="{{ old('stok_min', $barang->stok_min) }}" min="0" step="1" placeholder="10">
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('barang.index') }}" class="btn flex items-center gap-2" style="border: 1px solid var(--border);">Batal</a>
                <button type="submit" class="btn btn-primary flex items-center gap-2">
                    <span class="material-symbols-outlined" style="font-size: 18px;">save</span>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
