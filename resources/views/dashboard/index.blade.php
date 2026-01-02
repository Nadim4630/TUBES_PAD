@extends('layout.app')

@section('content')
    <div class="mb-6">
        <h2 style="font-weight: 700; font-size: 1.5rem; color: var(--text-primary);">Inventory Overview</h2>
        <p style="color: var(--text-secondary);">Ringkasan stok dan aktivitas hari ini.</p>
    </div>

    <div class="grid grid-cols-4 gap-6">
        <div class="card">
            <div style="display:flex; align-items:center; justify-content:space-between;">
                <div>
                    <div style="color: var(--text-secondary); font-size: 0.75rem;">Total Barang</div>
                    <div style="font-size: 1.75rem; font-weight: 700;">{{ $totalBarang }}</div>
                </div>
                <span class="material-symbols-outlined" style="color: var(--primary);">inventory_2</span>
            </div>
        </div>
        <div class="card">
            <div style="display:flex; align-items:center; justify-content:space-between;">
                <div>
                    <div style="color: var(--text-secondary); font-size: 0.75rem;">Total Stok</div>
                    <div style="font-size: 1.75rem; font-weight: 700;">{{ $totalStok }}</div>
                </div>
                <span class="material-symbols-outlined" style="color: var(--primary);">stacked_bar_chart</span>
            </div>
        </div>
        <div class="card">
            <div style="display:flex; align-items:center; justify-content:space-between;">
                <div>
                    <div style="color: var(--text-secondary); font-size: 0.75rem;">Low Stock</div>
                    <div style="font-size: 1.75rem; font-weight: 700;">{{ $lowStock }}</div>
                </div>
                <span class="material-symbols-outlined" style="color: var(--warning);">warning</span>
            </div>
        </div>
        <div class="card">
            <div style="display:flex; align-items:center; justify-content:space-between;">
                <div>
                    <div style="color: var(--text-secondary); font-size: 0.75rem;">Masuk/Keluar Hari Ini</div>
                    <div style="font-size: 1.5rem; font-weight: 700;">{{ $masukHariIni }} / {{ $keluarHariIni }}</div>
                </div>
                <span class="material-symbols-outlined" style="color: var(--success);">monitoring</span>
            </div>
        </div>
    </div>
@endsection
