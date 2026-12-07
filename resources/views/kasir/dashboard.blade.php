@extends('layouts.app')

@section('title', 'Dashboard Petugas | InoMitha')
@section('page-title', 'Dashboard Petugas')
@section('page-subtitle', 'Ringkasan aktivitas penjualan dan operasional hari ini')

@push('styles')
<style>
    .im-kasir-actions {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .im-kasir-action-card {
        display: flex;
        flex-direction: column;
        gap: 12px;
        padding: 22px;
        border: 1px solid var(--im-border);
        border-radius: 16px;
        background: linear-gradient(145deg, #ffffff 0%, #fcf4f8 100%);
        box-shadow: 0 6px 20px rgba(143, 70, 103, 0.07);
        transition: transform var(--im-transition), border-color var(--im-transition), background var(--im-transition), box-shadow var(--im-transition);
    }

    .im-kasir-action-card:hover {
        transform: translateY(-4px);
        border-color: var(--im-primary);
        background: linear-gradient(145deg, #ffffff 0%, #faeef4 100%);
        box-shadow: 0 14px 30px rgba(143, 70, 103, 0.16);
    }

    .im-kasir-action-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #8f4667, #bd6688);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(143, 70, 103, 0.25);
    }

    .im-kasir-action-title {
        font-size: 1.0625rem;
        font-weight: 800;
        color: var(--im-text);
    }

    .im-kasir-action-desc {
        font-size: 0.9375rem;
        color: var(--im-text-muted);
        line-height: 1.5;
    }

    @media (max-width: 1120px) {
        .im-kasir-actions {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .im-kasir-actions {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

    {{-- HERO --}}
    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="store" size="16" />
                <span>Workspace Petugas</span>
            </div>
            <h1 class="im-hero-title">Selamat Datang, {{ auth()->user()->name }}!</h1>
            <p class="im-hero-desc">
                Kelola transaksi penjualan pelanggan, periksa katalog produk, dan catat
                pergerakan stok harian IntanMitha Collection dengan cepat dan akurat.
            </p>
        </div>

        <div class="im-hero-actions">
            <a href="{{ route('sales.create') }}" class="im-btn im-btn-hero">
                <x-icon name="plus" size="18" />
                <span>Transaksi Baru</span>
            </a>
            <a href="{{ route('customers.index') }}" class="im-btn im-btn-hero-outline">
                <x-icon name="users" size="18" />
                <span>Data Pelanggan</span>
            </a>
        </div>
    </section>

    {{-- STATS --}}
    <section class="im-stats-grid im-stats-grid-2">
        <article class="im-stat-card is-teal">
            <div class="im-stat-top">
                <span class="im-stat-label">Transaksi Anda Hari Ini</span>
                <div class="im-stat-icon">
                    <x-icon name="shopping-bag" size="22" />
                </div>
            </div>
            <div class="im-stat-value">{{ number_format($todayTransactions, 0, ',', '.') }}</div>
            <div class="im-stat-note">Total transaksi berstatus selesai hari ini</div>
        </article>

        <article class="im-stat-card">
            <div class="im-stat-top">
                <span class="im-stat-label">Penjualan Anda Hari Ini</span>
                <div class="im-stat-icon">
                    <x-icon name="wallet" size="22" />
                </div>
            </div>
            <div class="im-stat-value">Rp {{ number_format($todaySales, 0, ',', '.') }}</div>
            <div class="im-stat-note">Akumulasi nilai penjualan hari ini</div>
        </article>
    </section>

    {{-- QUICK ACCESS --}}
    <section class="im-card">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="layout-dashboard" size="20" />
                    <span>Akses Cepat Petugas</span>
                </h3>
                <p class="im-card-sub">Pintasan fitur operasional harian</p>
            </div>
        </div>
        <div class="im-card-body">
            <div class="im-kasir-actions">
                <a href="{{ route('sales.create') }}" class="im-kasir-action-card">
                    <div class="im-kasir-action-icon">
                        <x-icon name="shopping-bag" size="22" />
                    </div>
                    <div class="im-kasir-action-title">Transaksi Baru</div>
                    <div class="im-kasir-action-desc">Buat nota penjualan dan pilih produk pelanggan.</div>
                </a>

                <a href="{{ route('customers.index') }}" class="im-kasir-action-card">
                    <div class="im-kasir-action-icon" style="background: linear-gradient(135deg, #b87d24, #e2aa4b); color: #ffffff; box-shadow: 0 8px 18px rgba(201, 141, 50, 0.25);">
                        <x-icon name="users" size="22" />
                    </div>
                    <div class="im-kasir-action-title">Data Pelanggan</div>
                    <div class="im-kasir-action-desc">Tambah atau perbarui informasi kontak pelanggan.</div>
                </a>

                <a href="{{ route('inventory.stock-in.create') }}" class="im-kasir-action-card">
                    <div class="im-kasir-action-icon" style="background: linear-gradient(135deg, #0f766e, #14b8a6); color: #ffffff; box-shadow: 0 8px 18px rgba(15, 118, 110, 0.25);">
                        <x-icon name="package-plus" size="22" />
                    </div>
                    <div class="im-kasir-action-title">Stok Masuk</div>
                    <div class="im-kasir-action-desc">Catat penambahan stok barang yang baru datang.</div>
                </a>

                <a href="{{ route('inventory.stock-out.create') }}" class="im-kasir-action-card">
                    <div class="im-kasir-action-icon" style="background: linear-gradient(135deg, #273c75, #4b6cb7); color: #ffffff; box-shadow: 0 8px 18px rgba(39, 60, 117, 0.25);">
                        <x-icon name="package-minus" size="22" />
                    </div>
                    <div class="im-kasir-action-title">Stok Keluar</div>
                    <div class="im-kasir-action-desc">Catat barang keluar di luar transaksi penjualan.</div>
                </a>
            </div>
        </div>
    </section>

    {{-- RECENT SALES --}}
    <section class="im-card">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="receipt" size="20" />
                    <span>Transaksi Terbaru Anda</span>
                </h3>
                <p class="im-card-sub">5 transaksi terakhir yang Anda catat</p>
            </div>
            <a href="{{ route('sales.index') }}" class="im-btn im-btn-primary im-btn-sm">
                Lihat Semua
            </a>
        </div>

        @if ($recentSales->isEmpty())
            <div class="im-empty">
                <div class="im-empty-icon">
                    <x-icon name="shopping-bag" size="26" />
                </div>
                <h4>Belum Ada Transaksi</h4>
                <p>Anda belum mencatat transaksi penjualan. Klik tombol Transaksi Baru untuk memulai.</p>
                <a href="{{ route('sales.create') }}" class="im-btn im-btn-primary">
                    <x-icon name="plus" size="18" />
                    <span>Buat Transaksi Pertama</span>
                </a>
            </div>
        @else
            <div class="im-table-wrap">
                <table class="im-table">
                    <thead>
                        <tr>
                            <th>Kode Invoice</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Item</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentSales as $sale)
                            <tr>
                                <td class="im-tabular">
                                    <strong>{{ $sale->invoice_number }}</strong>
                                </td>
                                <td class="im-tabular">
                                    {{ \Carbon\Carbon::parse($sale->sale_date)->format('d M Y, H:i') }}
                                </td>
                                <td>{{ $sale->customer->name ?? 'Pelanggan Umum' }}</td>
                                <td class="im-tabular">{{ $sale->items_count }} item</td>
                                <td class="im-tabular">
                                    <strong>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</strong>
                                </td>
                                <td>
                                    @if ($sale->status === 'completed')
                                        <span class="im-badge im-badge-success">Selesai</span>
                                    @else
                                        <span class="im-badge im-badge-danger">Dibatalkan</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('sales.show', $sale) }}" class="im-btn im-btn-secondary im-btn-sm">
                                        <x-icon name="eye" size="16" />
                                        <span>Detail</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

@endsection
