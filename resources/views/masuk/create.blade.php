@extends('layout.app')

@section('content')
    <div class="mb-6">
        <a href="{{ route('masuk.index') }}" class="flex items-center gap-1" style="color: var(--text-secondary); font-size: 0.875rem; text-decoration: none;">
            <span class="material-symbols-outlined" style="font-size: 18px;">arrow_back</span>
            Kembali ke Riwayat
        </a>
        <h2 class="mt-2" style="font-weight: 700; font-size: 1.5rem; color: var(--text-primary);">Input Transaksi Masuk</h2>
    </div>

    <div class="card" style="max-width: 720px; margin: 0 auto;">
        <form action="{{ route('masuk.store') }}" method="POST">
            @csrf
            @if ($errors->any())
                <div style="background-color: #fef2f2; color: #ef4444; padding: 0.75rem; border-radius: 0.375rem; margin-bottom: 1rem;">
                    {{ $errors->first() }}
                </div>
            @endif
            <div class="grid grid-cols-2 gap-6">
                <div class="input-group">
                    <label for="tanggal" style="margin-bottom: 0.5rem; display: block; font-weight: 500; color: var(--text-primary);">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                </div>
                
                <div class="input-group">
                    <label for="barang_id" style="margin-bottom: 0.5rem; display: block; font-weight: 500; color: var(--text-primary);">Barang</label>
                    <select id="barang_id" name="barang_id" class="form-control" required>
                        <option value="">Pilih Barang</option>
                        @foreach ($barangs as $b)
                            <option value="{{ $b->id }}">{{ $b->kode }} - {{ $b->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="input-group">
                    <label for="jumlah" style="margin-bottom: 0.5rem; display: block; font-weight: 500; color: var(--text-primary);">Jumlah Masuk</label>
                    <input type="number" id="jumlah" name="jumlah" class="form-control" min="1" step="1" placeholder="0" required>
                </div>

                <div class="input-group">
                    <label for="sumber" style="margin-bottom: 0.5rem; display: block; font-weight: 500; color: var(--text-primary);">Sumber / Supplier</label>
                    <input type="text" id="sumber" name="sumber" class="form-control" placeholder="Nama Supplier atau Sumber">
                </div>

                <div class="input-group" style="grid-column: span 2;">
                    <label for="keterangan" style="margin-bottom: 0.5rem; display: block; font-weight: 500; color: var(--text-primary);">Keterangan</label>
                    <input type="text" id="keterangan" name="keterangan" class="form-control" placeholder="Catatan tambahan (opsional)">
                </div>
            </div>
            
            <div class="flex justify-end gap-3 mt-6">
                <button type="submit" class="btn btn-primary flex items-center gap-2">
                    <span class="material-symbols-outlined" style="font-size: 18px;">save</span>
                    Simpan Transaksi Masuk
                </button>
            </div>
        </form>
    </div>
@endsection
