@extends('layouts.app')

@section('title', 'Transaksi Penjualan | InoMitha')
@section('page-title', 'Transaksi Penjualan')
@section('page-subtitle', auth()->user()->isAdmin()
    ? 'Kelola seluruh transaksi penjualan IntanMitha Collection'
    : 'Kelola transaksi penjualan yang Anda lakukan')

@section('content')

    <nav class="im-breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <span>Transaksi Penjualan</span>
    </nav>

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="shopping-bag" size="16" />
                <span>Sales Management</span>
            </div>
            <h1 class="im-hero-title">Transaksi Penjualan</h1>
            <p class="im-hero-desc">
                @if (auth()->user()->isAdmin())
                    Kelola seluruh transaksi penjualan IntanMitha Collection secara terintegrasi
                    dengan data pelanggan, produk, dan persediaan stok otomatis.
                @else
                    Kelola transaksi penjualan yang Anda lakukan, mulai dari pemilihan pelanggan,
                    produk, hingga penyelesaian pembayaran.
                @endif
            </p>
        </div>

        <div class="im-hero-actions">
            <a href="{{ route('sales.create') }}" class="im-btn im-btn-hero">
                <x-icon name="plus" size="18" />
                <span>Transaksi Baru</span>
            </a>
        </div>
    </section>

    <section class="im-stats-grid">
        <article class="im-stat-card">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Penjualan</span>
                <div class="im-stat-icon"><x-icon name="wallet" size="22" /></div>
            </div>
            <div class="im-stat-value">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
            <div class="im-stat-note">
                {{ auth()->user()->isAdmin() ? 'Dari seluruh transaksi selesai' : 'Dari transaksi selesai milik Anda' }}
            </div>
        </article>

        <article class="im-stat-card is-teal">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Transaksi</span>
                <div class="im-stat-icon"><x-icon name="receipt" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($totalTransactions, 0, ',', '.') }}</div>
            <div class="im-stat-note">Transaksi berhasil diselesaikan</div>
        </article>

        <article class="im-stat-card is-gold">
            <div class="im-stat-top">
                <span class="im-stat-label">Penjualan Hari Ini</span>
                <div class="im-stat-icon"><x-icon name="trending-up" size="22" /></div>
            </div>
            <div class="im-stat-value">Rp {{ number_format($todaySales, 0, ',', '.') }}</div>
            <div class="im-stat-note">Pendapatan transaksi hari ini</div>
        </article>

        <article class="im-stat-card is-navy">
            <div class="im-stat-top">
                <span class="im-stat-label">Transaksi Hari Ini</span>
                <div class="im-stat-icon"><x-icon name="check-circle-2" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($todayTransactions, 0, ',', '.') }}</div>
            <div class="im-stat-note">Transaksi selesai hari ini</div>
        </article>
    </section>

    <section class="im-card">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="receipt" size="20" />
                    <span>Daftar Transaksi</span>
                </h3>
                <p class="im-card-sub">
                    {{ auth()->user()->isAdmin()
                        ? 'Seluruh transaksi terbaru ditampilkan terlebih dahulu.'
                        : 'Transaksi yang Anda lakukan ditampilkan terlebih dahulu.' }}
                </p>
            </div>
            <span class="im-badge im-badge-primary im-tabular">
                {{ number_format($sales->total(), 0, ',', '.') }} Transaksi
            </span>
        </div>

        <div class="im-card-body" style="border-bottom: 1px solid var(--im-border);">
            <form action="{{ route('sales.index') }}" method="GET" class="im-filter-bar">
                <div class="im-filter-group">
                    <label for="search" class="im-label">Pencarian</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        class="im-input"
                        placeholder="{{ auth()->user()->isAdmin() ? 'Cari invoice, pelanggan, atau kasir...' : 'Cari invoice atau pelanggan...' }}"
                    >
                </div>

                <div class="im-filter-group">
                    <label for="status" class="im-label">Status</label>
                    <select name="status" id="status" class="im-select">
                        <option value="">Semua Status</option>
                        <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <div class="im-filter-group">
                    <label for="date_from" class="im-label">Dari Tanggal</label>
                    <input type="date" id="date_from" name="date_from" value="{{ $dateFrom }}" class="im-input">
                </div>

                <div class="im-filter-group">
                    <label for="date_to" class="im-label">Sampai Tanggal</label>
                    <input type="date" id="date_to" name="date_to" value="{{ $dateTo }}" class="im-input">
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="im-btn im-btn-primary">
                        <x-icon name="search" size="18" />
                        <span>Terapkan</span>
                    </button>
                    <a href="{{ route('sales.index') }}" class="im-btn im-btn-secondary">Reset</a>
                </div>
            </form>
        </div>

        @if ($sales->count() > 0)
            <div class="im-table-wrap">
                <table class="im-table">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Pelanggan</th>
                            <th>Item</th>
                            <th>Total</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Kasir</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sales as $sale)
                            <tr>
                                <td class="im-tabular">
                                    <div style="font-weight: 800; color: var(--im-primary-dark);">{{ $sale->invoice_number }}</div>
                                    <div style="font-size: 0.875rem; color: var(--im-text-muted);">
                                        {{ $sale->sale_date->format('d M Y, H:i') }} WIB
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 700;">{{ $sale->customer?->name ?? 'Pelanggan Umum' }}</div>
                                    <div style="font-size: 0.875rem; color: var(--im-text-muted);">
                                        {{ $sale->customer?->customer_code ?? 'Non-Member' }}
                                    </div>
                                </td>
                                <td class="im-tabular">{{ $sale->items_count ?? $sale->items->count() }} item</td>
                                <td class="im-tabular">
                                    <strong>Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</strong>
                                </td>
                                <td>
                                    @if (($sale->payment_method ?? 'cash') === 'qris')
                                        <span class="im-badge im-badge-info">QRIS</span>
                                    @else
                                        <span class="im-badge im-badge-neutral">CASH</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($sale->status === 'completed')
                                        <span class="im-badge im-badge-success">Selesai</span>
                                    @else
                                        <span class="im-badge im-badge-danger">Dibatalkan</span>
                                    @endif
                                </td>
                                <td>{{ $sale->user?->name ?? '-' }}</td>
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

            @if ($sales->hasPages())
                <div class="im-pagination">
                    {{ $sales->links() }}
                </div>
            @endif
        @else
            <div class="im-empty">
                <div class="im-empty-icon"><x-icon name="shopping-bag" size="26" /></div>
                <h4>Belum Ada Transaksi</h4>
                <p>Belum ada transaksi yang sesuai dengan filter atau pencatatan saat ini.</p>
                <a href="{{ route('sales.create') }}" class="im-btn im-btn-primary">
                    <x-icon name="plus" size="18" />
                    <span>Buat Transaksi Baru</span>
                </a>
            </div>
        @endif
    </section>

@endsection
