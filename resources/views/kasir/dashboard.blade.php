@extends('layouts.app')

@section('title', 'Dashboard Petugas - InoMitha')
@section('page-title', 'Dashboard Petugas')
@section('page-subtitle', 'Ringkasan aktivitas penjualan hari ini')

@section('content')

<style>
    .welcome-card {
        padding: 28px;
        border-radius: 18px;
        color: white;
        background: linear-gradient(120deg, #754058, #bd6688);
        margin-bottom: 24px;
    }

    .welcome-card h2 {
        font-size: 23px;
        margin-bottom: 8px;
    }

    .welcome-card p {
        font-size: 13px;
        opacity: .9;
        line-height: 1.6;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .stat-card {
        padding: 23px;
        border: 1px solid #eee3e8;
        border-radius: 15px;
        background: white;
    }

    .stat-card span {
        color: #947e89;
        font-size: 12px;
    }

    .stat-card h3 {
        margin-top: 12px;
        color: #65364d;
        font-size: 25px;
    }

    .section-card {
        padding: 23px;
        border: 1px solid #eee3e8;
        border-radius: 15px;
        background: white;
        margin-bottom: 22px;
    }

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .section-heading h3 {
        color: #65364d;
        font-size: 15px;
    }

    .action-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .action-link {
        display: block;
        padding: 19px;
        border: 1px solid #eee3e8;
        border-radius: 12px;
        color: #65364d;
        background: #fdf9fb;
        transition: .2s;
    }

    .action-link:hover {
        border-color: #bd6688;
        background: #f7e8ee;
        transform: translateY(-2px);
    }

    .action-link strong {
        display: block;
        margin-bottom: 6px;
        font-size: 13px;
    }

    .action-link small {
        color: #947e89;
        font-size: 11px;
    }

    .sales-table {
        width: 100%;
        border-collapse: collapse;
    }

    .sales-table th,
    .sales-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #f0e7eb;
        text-align: left;
        font-size: 11px;
    }

    .sales-table th {
        color: #947e89;
        font-weight: 600;
    }

    .sales-table td {
        color: #5f4652;
    }

    .status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        background: #eef9f1;
        color: #38694a;
    }

    .status.cancelled {
        background: #fff2f5;
        color: #8d4356;
    }

    .empty-state {
        padding: 25px;
        color: #947e89;
        font-size: 12px;
        text-align: center;
    }

    .view-link {
        color: #8f4667;
        font-size: 11px;
        font-weight: 700;
    }

    @media (max-width: 650px) {
        .stats-grid,
        .action-grid {
            grid-template-columns: 1fr;
        }

        .section-card {
            overflow-x: auto;
        }

        .sales-table {
            min-width: 520px;
        }
    }
</style>

<div class="welcome-card">
    <h2>Selamat datang, {{ auth()->user()->name }}!</h2>
    <p>
        Selamat bekerja di InoMitha. Pantau aktivitas penjualan
        dan kelola transaksi pelanggan melalui halaman ini.
    </p>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <span>Transaksi Hari Ini</span>
        <h3>{{ number_format($todayTransactions, 0, ',', '.') }}</h3>
    </div>

    <div class="stat-card">
        <span>Penjualan Hari Ini</span>
        <h3>Rp {{ number_format($todaySales, 0, ',', '.') }}</h3>
    </div>

</div>

<div class="section-card">
    <div class="section-heading">
        <h3>Akses Cepat</h3>
    </div>

    <div class="action-grid">
        <a href="{{ route('sales.create') }}" class="action-link">
            <strong>+ Buat Transaksi</strong>
            <small>Catat transaksi penjualan pelanggan</small>
        </a>

        <a href="{{ route('sales.index') }}" class="action-link">
            <strong>Daftar Penjualan</strong>
            <small>Lihat transaksi penjualan</small>
        </a>

        <a href="{{ route('inventory.stock-in.create') }}" class="action-link">
            <strong>Stok Masuk</strong>
            <small>Catat penambahan persediaan</small>
        </a>

        <a href="{{ route('inventory.stock-out.create') }}" class="action-link">
            <strong>Stok Keluar</strong>
            <small>Catat pengurangan persediaan</small>
        </a>
    </div>
</div>

<div class="section-card">
    <div class="section-heading">
        <h3>Transaksi Terbaru Saya</h3>
        <a href="{{ route('sales.index') }}" class="view-link">
            Lihat Semua
        </a>
    </div>

    @if ($recentSales->isEmpty())
        <div class="empty-state">
            Belum ada transaksi yang dicatat.
        </div>
    @else
        <table class="sales-table">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recentSales as $sale)
                    <tr>
                        <td>{{ $sale->invoice_number }}</td>
                        <td>{{ $sale->customer?->name ?? 'Umum' }}</td>
                        <td>{{ $sale->sale_date }}</td>
                        <td>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                        <td>
                            <span class="status {{ $sale->status === 'cancelled' ? 'cancelled' : '' }}">
                                {{ ucfirst($sale->status) }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@endsection
