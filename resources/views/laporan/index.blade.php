@extends('layout.app')

@section('content')
    <div class="mb-6">
        <h2 style="font-weight: 700; font-size: 1.5rem; color: var(--text-primary);">Laporan Transaksi</h2>
        <p style="color: var(--text-secondary);">Rekapitulasi seluruh transaksi masuk dan keluar.</p>
    </div>

    

    <div class="grid grid-cols-2 gap-6">
        <div class="card">
            <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem;">Transaksi Masuk</h3>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Sumber</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($masuk as $t)
                            <tr>
                                <td>{{ \Illuminate\Support\Carbon::parse($t->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $t->barang->nama }}</td>
                                <td>{{ $t->jumlah }}</td>
                                <td>{{ $t->sumber }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="color: var(--text-secondary);">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem;">Transaksi Keluar</h3>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Penerima</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($keluar as $t)
                            <tr>
                                <td>{{ \Illuminate\Support\Carbon::parse($t->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $t->barang->nama }}</td>
                                <td>{{ $t->jumlah }}</td>
                                <td>{{ $t->penerima }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="color: var(--text-secondary);">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
