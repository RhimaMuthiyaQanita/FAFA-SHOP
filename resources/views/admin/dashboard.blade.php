@extends('layouts.admin')

@section('title', 'Dashboard — Admin Fafa Shop')

@section('breadcrumb')
/ <span>Dashboard</span>
@endsection

@section('content')

{{-- STATS PENJUALAN --}}
<p style="font-size:.8rem; color:#747474; font-weight:700; margin-bottom:12px; letter-spacing:.5px;">PENJUALAN</p>
<div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:16px; margin-bottom:24px;">
    <div class="stat-card">
        <div class="stat-icon">
            <span class="material-symbols-outlined">payments</span>
        </div>
        <div>
            <p style="font-size:.8rem; color:#747474; margin:0 0 4px;">Total Pendapatan</p>
            <p style="font-size:1.3rem; font-weight:800; color:#181818; margin:0;">
                Rp. {{ number_format($totalOrders * 150000, 0, ',', '.') }}
            </p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <span class="material-symbols-outlined">shopping_bag</span>
        </div>
        <div>
            <p style="font-size:.8rem; color:#747474; margin:0 0 4px;">Pesanan Bulan Ini</p>
            <p style="font-size:1.3rem; font-weight:800; color:#181818; margin:0;">
                Rp. {{ number_format($totalOrders * 150000, 0, ',', '.') }}
            </p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <span class="material-symbols-outlined">shopping_basket</span>
        </div>
        <div>
            <p style="font-size:.8rem; color:#747474; margin:0 0 4px;">Total Pemesanan</p>
            <p style="font-size:1.3rem; font-weight:800; color:#181818; margin:0;">{{ $totalOrders }}</p>
        </div>
    </div>
</div>

{{-- STATS PRODUK --}}
<p style="font-size:.8rem; color:#747474; font-weight:700; margin-bottom:12px; letter-spacing:.5px;">PRODUK</p>
<div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:16px; margin-bottom:24px;">
    <div class="stat-card">
        <div class="stat-icon">
            <span class="material-symbols-outlined">inventory_2</span>
        </div>
        <div>
            <p style="font-size:.8rem; color:#747474; margin:0 0 4px;">Total Produk</p>
            <p style="font-size:1.3rem; font-weight:800; color:#181818; margin:0;">{{ $totalProducts }}</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fee2e2;">
            <span class="material-symbols-outlined" style="color:#dc2626;">remove_shopping_cart</span>
        </div>
        <div>
            <p style="font-size:.8rem; color:#747474; margin:0 0 4px;">Produk Habis</p>
            <p style="font-size:1.3rem; font-weight:800; color:#181818; margin:0;">0</p>
        </div>
    </div>
</div>

{{-- GRAFIK --}}
<div class="card">
    <div style="display:flex; align-items:center; gap:8px; margin-bottom:20px;">
        <span class="material-symbols-outlined" style="color:#E91E8C;">bar_chart</span>
        <h2 style="font-size:1rem; font-weight:800; color:#181818;">Grafik Penjualan 7 Hari Terakhir</h2>
    </div>
    <canvas id="salesChart" height="80"></canvas>
</div>

@push('scripts')
<script>
const ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
        datasets: [{
            label: 'Penjualan',
            data: [120, 200, 150, 80, 70, 110, 130],
            backgroundColor: function(context) {
                const index = context.dataIndex;
                const value = context.dataset.data[index];
                const max = Math.max(...context.dataset.data);
                return value === max ? '#12172B' : '#CBD5E1';
            },
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: '#f0f0f0' },
                ticks: { font: { family: 'Mulish' } }
            },
            x: {
                grid: { display: false },
                ticks: { font: { family: 'Mulish' } }
            }
        }
    }
});
</script>
@endpush

@endsection
