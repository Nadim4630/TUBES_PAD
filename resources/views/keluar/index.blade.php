@extends('layout.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 style="font-weight: 700; font-size: 1.5rem; color: var(--text-primary);">Transaksi Barang Keluar</h2>
            <p style="color: var(--text-secondary);">Catat pengurangan stok atau pemakaian barang.</p>
        </div>
        <a href="{{ route('keluar.create') }}" class="btn btn-danger flex items-center gap-2">
            <span class="material-symbols-outlined" style="font-size: 20px;">add</span>
            Input Transaksi
        </a>
    </div>

    <div class="card">
        <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1.5rem;">Riwayat Barang Keluar</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Penerima</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $t)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($t->tanggal)->format('d/m/Y') }}</td>
                            <td>{{ $t->barang->nama }}</td>
                            <td>{{ $t->jumlah }}</td>
                            <td>{{ $t->penerima }}</td>
                            <td>{{ $t->keterangan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="color: var(--text-secondary);">Belum ada transaksi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex justify-between items-center mt-6">
            <span style="font-size: 0.875rem; color: var(--text-secondary);">Total: {{ $items->total() }}</span>
            {{ $items->links() }}
        </div>
    </div>
@endsection
