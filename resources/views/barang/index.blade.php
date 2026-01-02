@extends('layout.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 style="font-weight: 700; font-size: 1.5rem; color: var(--text-primary);">Master Barang</h2>
            <p style="color: var(--text-secondary);">Kelola data barang dan stok inventaris.</p>
        </div>
        <a href="{{ route('barang.create') }}" class="btn btn-primary flex items-center gap-2">
            <span class="material-symbols-outlined" style="font-size: 20px;">add</span>
            Tambah Barang
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th>Rak</th>
                        <th>Stok</th>
                        <th>Min. Stok</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $b)
                        <tr>
                            <td style="font-weight: 500;">{{ $b->kode }}</td>
                            <td>{{ $b->nama }}</td>
                            <td>{{ $b->satuan }}</td>
                            <td>{{ $b->rak }}</td>
                            <td>{{ $b->stok }}</td>
                            <td>{{ $b->stok_min }}</td>
                            <td class="text-end">
                                <a href="{{ route('barang.edit', $b->id) }}" class="btn btn-sm flex items-center gap-1 inline-flex" style="color: var(--primary); border: 1px solid var(--border);">
                                    <span class="material-symbols-outlined" style="font-size: 16px;">edit</span>
                                    Edit
                                </a>
                                <form action="{{ route('barang.destroy', $b->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger flex items-center gap-1 inline-flex" onclick="return confirm('Hapus barang ini?')">
                                        <span class="material-symbols-outlined" style="font-size: 16px;">delete</span>
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="color: var(--text-secondary);">Belum ada data</td>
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
