@extends('layouts.app')

@section('title', 'Dashboard | InoMitha')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan bisnis IntanMitha Collection')

@push('styles')
<style>
    .im-dash-grid-2 {
        display: grid;
        grid-template-columns: 1.55fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }

    .im-dash-equal-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }

    .im-chart-wrap {
        position: relative;
        height: 320px;
        width: 100%;
    }

    .im-stock-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .im-stock-tier {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 16px 18px;
        border-radius: 14px;
        border: 1px solid var(--im-border);
        background: var(--im-surface-alt);
    }

    .im-stock-tier-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .im-stock-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .im-stock-dot.is-safe { background: var(--im-success); box-shadow: 0 0 0 4px rgba(21, 128, 61, 0.14); }
    .im-stock-dot.is-low { background: var(--im-warning); box-shadow: 0 0 0 4px rgba(180, 83, 9, 0.14); }
    .im-stock-dot.is-out { background: var(--im-danger); box-shadow: 0 0 0 4px rgba(190, 18, 60, 0.14); }

    .im-stock-tier-name {
        font-size: 1rem;
        font-weight: 700;
        color: var(--im-text);
    }

    .im-stock-tier-sub {
        font-size: 0.875rem;
        color: var(--im-text-muted);
    }

    .im-stock-tier-count {
        font-size: 1.375rem;
        font-weight: 800;
        color: var(--im-text);
        font-variant-numeric: tabular-nums;
    }

    .im-item-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .im-item-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 14px 16px;
        border: 1px solid var(--im-border);
        border-radius: 14px;
        background: var(--im-surface-alt);
        transition: border-color var(--im-transition), background var(--im-transition);
    }

    .im-item-row:hover {
        border-color: var(--im-border-strong);
        background: var(--im-surface);
    }

    .im-item-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--im-text);
    }

    .im-item-meta {
        font-size: 0.875rem;
        color: var(--im-text-muted);
        margin-top: 2px;
    }

    .im-rank-badge {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.9375rem;
        flex-shrink: 0;
        background: var(--im-primary-light);
        color: var(--im-primary);
    }

    .im-quick-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }

    .im-quick-card {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 18px;
        border: 1px solid var(--im-border);
        border-radius: 16px;
        background: linear-gradient(145deg, #ffffff 0%, #fcf4f8 100%);
        box-shadow: 0 6px 20px rgba(143, 70, 103, 0.07);
        transition: transform var(--im-transition), border-color var(--im-transition), box-shadow var(--im-transition);
    }

    .im-quick-card:hover {
        transform: translateY(-3px);
        border-color: var(--im-primary);
        box-shadow: 0 14px 30px rgba(143, 70, 103, 0.16);
    }

    .im-quick-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: linear-gradient(135deg, #8f4667, #bd6688);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(143, 70, 103, 0.25);
    }

    .im-quick-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--im-text);
    }

    .im-quick-sub {
        font-size: 0.875rem;
        color: var(--im-text-muted);
    }

    @media (max-width: 1120px) {
        .im-dash-grid-2,
        .im-dash-equal-2 {
            grid-template-columns: 1fr;
        }

        .im-quick-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .im-quick-grid {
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
                <x-icon name="sparkles" size="16" />
                <span>Executive Business Overview</span>
            </div>
            <h1 class="im-hero-title">Selamat Datang, {{ auth()->user()->name }}!</h1>
            <p class="im-hero-desc">
                Pantau performa penjualan, kondisi stok produk, pelanggan, dan aktivitas
                transaksi IntanMitha Collection secara real-time dalam satu tampilan terpusat.
            </p>
        </div>

        <div class="im-hero-summary">
            <span class="im-hero-summary-label">Penjualan Hari Ini</span>
            <span class="im-hero-summary-value">Rp {{ number_format($todaySales, 0, ',', '.') }}</span>
            <span class="im-hero-summary-note">
                {{ number_format($todayTransactions, 0, ',', '.') }} transaksi selesai hari ini
            </span>
        </div>
    </section>

    {{-- MAIN STATS --}}
    <section class="im-stats-grid">
        <article class="im-stat-card">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Pendapatan</span>
                <div class="im-stat-icon">
                    <x-icon name="wallet" size="22" />
                </div>
            </div>
            <div class="im-stat-value">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
            <div class="im-stat-note">Akumulasi seluruh transaksi selesai</div>
        </article>

        <article class="im-stat-card is-teal">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Transaksi</span>
                <div class="im-stat-icon">
                    <x-icon name="shopping-bag" size="22" />
                </div>
            </div>
            <div class="im-stat-value">{{ number_format($totalTransactions, 0, ',', '.') }}</div>
            <div class="im-stat-note">Transaksi berstatus selesai</div>
        </article>

        <article class="im-stat-card is-gold">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Pelanggan</span>
                <div class="im-stat-icon">
                    <x-icon name="users" size="22" />
                </div>
            </div>
            <div class="im-stat-value">{{ number_format($totalCustomers, 0, ',', '.') }}</div>
            <div class="im-stat-note">Pelanggan terdaftar di sistem</div>
        </article>

        <article class="im-stat-card is-navy">
            <div class="im-stat-top">
                <span class="im-stat-label">Produk Aktif</span>
                <div class="im-stat-icon">
                    <x-icon name="package" size="22" />
                </div>
            </div>
            <div class="im-stat-value">{{ number_format($activeProducts, 0, ',', '.') }}</div>
            <div class="im-stat-note">Produk siap jual di katalog</div>
        </article>
    </section>

    {{-- QUICK ACTIONS --}}
    <section class="im-quick-grid">
        <a href="{{ route('sales.create') }}" class="im-quick-card">
            <div class="im-quick-icon">
                <x-icon name="plus" size="22" />
            </div>
            <div>
                <div class="im-quick-title">Buat Penjualan</div>
                <div class="im-quick-sub">Catat transaksi baru</div>
            </div>
        </a>

        <a href="{{ route('products.index') }}" class="im-quick-card">
            <div class="im-quick-icon" style="background: linear-gradient(135deg, #0f766e, #14b8a6); color: #ffffff; box-shadow: 0 8px 18px rgba(15, 118, 110, 0.25);">
                <x-icon name="package" size="22" />
            </div>
            <div>
                <div class="im-quick-title">Kelola Produk</div>
                <div class="im-quick-sub">Katalog &amp; kategori</div>
            </div>
        </a>

        <a href="{{ route('inventory.index') }}" class="im-quick-card">
            <div class="im-quick-icon" style="background: linear-gradient(135deg, #b87d24, #e2aa4b); color: #ffffff; box-shadow: 0 8px 18px rgba(201, 141, 50, 0.25);">
                <x-icon name="warehouse" size="22" />
            </div>
            <div>
                <div class="im-quick-title">Cek Persediaan</div>
                <div class="im-quick-sub">Pantau stok masuk/keluar</div>
            </div>
        </a>

        <a href="{{ route('reports.index') }}" class="im-quick-card">
            <div class="im-quick-icon" style="background: linear-gradient(135deg, #273c75, #4b6cb7); color: #ffffff; box-shadow: 0 8px 18px rgba(39, 60, 117, 0.25);">
                <x-icon name="bar-chart-3" size="22" />
            </div>
            <div>
                <div class="im-quick-title">Lihat Laporan</div>
                <div class="im-quick-sub">Analisis &amp; cetak</div>
            </div>
        </a>
    </section>

    {{-- CHART + STOCK OVERVIEW --}}
    <section class="im-dash-grid-2">
        <div class="im-card" style="margin-bottom: 0;">
            <div class="im-card-header">
                <div>
                    <h3 class="im-card-title">
                        <x-icon name="trending-up" size="20" />
                        <span>Tren Penjualan 6 Bulan Terakhir</span>
                    </h3>
                    <p class="im-card-sub">Grafik pendapatan bulanan dari transaksi selesai</p>
                </div>
                <a href="{{ route('reports.index') }}" class="im-btn im-btn-secondary im-btn-sm">
                    Detail Laporan
                </a>
            </div>
            <div class="im-card-body">
                <div class="im-chart-wrap">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        <div class="im-card" style="margin-bottom: 0;">
            <div class="im-card-header">
                <div>
                    <h3 class="im-card-title">
                        <x-icon name="warehouse" size="20" />
                        <span>Status Persediaan</span>
                    </h3>
                    <p class="im-card-sub">Distribusi kondisi stok produk aktif</p>
                </div>
                <a href="{{ route('inventory.index') }}" class="im-btn im-btn-secondary im-btn-sm">
                    Persediaan
                </a>
            </div>
            <div class="im-card-body">
                <div class="im-stock-list">
                    <div class="im-stock-tier">
                        <div class="im-stock-tier-left">
                            <span class="im-stock-dot is-safe"></span>
                            <div>
                                <div class="im-stock-tier-name">Stok Aman</div>
                                <div class="im-stock-tier-sub">Di atas batas minimum</div>
                            </div>
                        </div>
                        <div class="im-stock-tier-count">{{ number_format($safeStockCount, 0, ',', '.') }}</div>
                    </div>

                    <div class="im-stock-tier">
                        <div class="im-stock-tier-left">
                            <span class="im-stock-dot is-low"></span>
                            <div>
                                <div class="im-stock-tier-name">Stok Menipis</div>
                                <div class="im-stock-tier-sub">Perlu segera restok</div>
                            </div>
                        </div>
                        <div class="im-stock-tier-count">{{ number_format($lowStockCount, 0, ',', '.') }}</div>
                    </div>

                    <div class="im-stock-tier">
                        <div class="im-stock-tier-left">
                            <span class="im-stock-dot is-out"></span>
                            <div>
                                <div class="im-stock-tier-name">Stok Habis</div>
                                <div class="im-stock-tier-sub">Tidak tersedia (0 unit)</div>
                            </div>
                        </div>
                        <div class="im-stock-tier-count">{{ number_format($outOfStockCount, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- STOCK ATTENTION & BEST SELLERS --}}
    <section class="im-dash-equal-2">
        <div class="im-card" style="margin-bottom: 0;">
            <div class="im-card-header">
                <div>
                    <h3 class="im-card-title">
                        <x-icon name="alert-triangle" size="20" />
                        <span>Perhatian Stok</span>
                    </h3>
                    <p class="im-card-sub">Produk dengan stok menipis atau habis</p>
                </div>
                <a href="{{ route('inventory.stock-in.create') }}" class="im-btn im-btn-teal im-btn-sm">
                    <x-icon name="plus" size="16" />
                    <span>Stok Masuk</span>
                </a>
            </div>
            <div class="im-card-body">
                @if ($stockAttentionProducts->isEmpty())
                    <div class="im-empty">
                        <div class="im-empty-icon">
                            <x-icon name="check-circle-2" size="26" />
                        </div>
                        <h4>Semua Stok Aman</h4>
                        <p>Tidak ada produk yang membutuhkan penambahan stok saat ini.</p>
                    </div>
                @else
                    <div class="im-item-list">
                        @foreach ($stockAttentionProducts as $product)
                            <div class="im-item-row">
                                <div>
                                    <div class="im-item-title">{{ $product->name }}</div>
                                    <div class="im-item-meta">
                                        {{ $product->category->name ?? 'Tanpa Kategori' }} &middot; Minimum: {{ $product->minimum_stock }}
                                    </div>
                                </div>
                                @if ($product->stock <= 0)
                                    <span class="im-badge im-badge-danger">Habis (0)</span>
                                @else
                                    <span class="im-badge im-badge-warning">Sisa {{ $product->stock }}</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="im-card" style="margin-bottom: 0;">
            <div class="im-card-header">
                <div>
                    <h3 class="im-card-title">
                        <x-icon name="award" size="20" />
                        <span>Produk Terlaris</span>
                    </h3>
                    <p class="im-card-sub">5 produk dengan penjualan tertinggi</p>
                </div>
                <a href="{{ route('products.index') }}" class="im-btn im-btn-secondary im-btn-sm">
                    Lihat Produk
                </a>
            </div>
            <div class="im-card-body">
                @if ($bestSellingProducts->isEmpty())
                    <div class="im-empty">
                        <div class="im-empty-icon">
                            <x-icon name="package" size="26" />
                        </div>
                        <h4>Belum Ada Data Penjualan</h4>
                        <p>Data produk terlaris akan muncul setelah transaksi selesai tercatat.</p>
                    </div>
                @else
                    <div class="im-item-list">
                        @foreach ($bestSellingProducts as $index => $item)
                            <div class="im-item-row">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <span class="im-rank-badge">#{{ $index + 1 }}</span>
                                    <div>
                                        <div class="im-item-title">{{ $item->product->name ?? 'Produk Dihapus' }}</div>
                                        <div class="im-item-meta">
                                            {{ $item->product->category->name ?? 'Tanpa Kategori' }} &middot;
                                            Rp {{ number_format($item->total_revenue, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                                <span class="im-badge im-badge-teal im-tabular">
                                    {{ number_format($item->total_quantity, 0, ',', '.') }} terjual
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- RECENT TRANSACTIONS --}}
    <section class="im-card">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="receipt" size="20" />
                    <span>Transaksi Terbaru</span>
                </h3>
                <p class="im-card-sub">5 aktivitas transaksi penjualan terakhir</p>
            </div>
            <a href="{{ route('sales.index') }}" class="im-btn im-btn-primary im-btn-sm">
                Semua Transaksi
            </a>
        </div>

        @if ($recentSales->isEmpty())
            <div class="im-empty">
                <div class="im-empty-icon">
                    <x-icon name="shopping-bag" size="26" />
                </div>
                <h4>Belum Ada Transaksi</h4>
                <p>Transaksi penjualan yang baru dibuat akan tampil di sini.</p>
            </div>
        @else
            <div class="im-table-wrap">
                <table class="im-table">
                    <thead>
                        <tr>
                            <th>Kode Invoice</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Petugas</th>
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
                                <td>{{ $sale->user->name ?? '-' }}</td>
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

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chartElement = document.getElementById('salesChart');
    if (!chartElement || typeof Chart === 'undefined') return;

    const chartLabels = @json($chartLabels);
    const chartSales = @json($chartSales);
    const chartTransactions = @json($chartTransactions);

    const ctx = chartElement.getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 320);
    gradient.addColorStop(0, 'rgba(107, 36, 71, 0.28)');
    gradient.addColorStop(1, 'rgba(107, 36, 71, 0.02)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: chartSales,
                borderColor: '#6b2447',
                backgroundColor: gradient,
                borderWidth: 3,
                fill: true,
                tension: 0.35,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#6b2447',
                pointBorderWidth: 3,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#260d1b',
                    titleFont: { size: 14, weight: '700' },
                    bodyFont: { size: 14 },
                    padding: 12,
                    cornerRadius: 10,
                    callbacks: {
                        label: function (context) {
                            const val = Number(context.raw || 0).toLocaleString('id-ID');
                            const txCount = chartTransactions[context.dataIndex] || 0;
                            return 'Rp ' + val + ' (' + txCount + ' transaksi)';
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: {
                        color: '#463845',
                        font: { size: 13, weight: '600' }
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: '#efe8ed' },
                    ticks: {
                        color: '#463845',
                        font: { size: 13, weight: '600' },
                        callback: function (value) {
                            return 'Rp ' + Number(value).toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush
