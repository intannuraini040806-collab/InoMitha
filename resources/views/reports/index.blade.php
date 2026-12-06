@extends('layouts.app')

@section('title', 'Laporan | InoMitha')
@section('page-title', 'Laporan')
@section('page-subtitle', $isAdmin
    ? 'Ringkasan dan analisis seluruh bisnis IntanMitha Collection'
    : 'Ringkasan penjualan dan aktivitas transaksi Anda')

@push('styles')
<style>
    .im-report-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
        margin-bottom: 24px;
    }

    .im-rank-pill {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.9375rem;
        background: var(--im-primary-light);
        color: var(--im-primary);
    }

    .im-report-footnote {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 18px 22px;
        border-radius: 16px;
        border: 1px solid var(--im-info-border);
        background: var(--im-info-bg);
        color: var(--im-info);
        font-size: 0.9375rem;
        line-height: 1.6;
    }

    @media (max-width: 1020px) {
        .im-report-grid-2 {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="bar-chart-3" size="16" />
                <span>Business Report</span>
            </div>
            <h1 class="im-hero-title">
                {{ $isAdmin ? 'Laporan IntanMitha Collection' : 'Laporan Penjualan Petugas' }}
            </h1>
            <p class="im-hero-desc">
                @if ($isAdmin)
                    Pantau performa penjualan, produk terlaris, pelanggan utama, dan kondisi
                    persediaan dalam satu laporan bisnis yang terintegrasi.
                @else
                    Pantau hasil penjualan, produk terlaris, pelanggan, dan transaksi yang telah Anda lakukan.
                @endif
            </p>
        </div>

        <div class="im-hero-actions no-print">
            <button type="button" class="im-btn im-btn-hero" onclick="window.print()">
                <x-icon name="printer" size="18" />
                <span>Cetak Laporan</span>
            </button>
        </div>
    </section>

    {{-- FILTER PERIODE --}}
    <section class="im-card no-print">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="calendar" size="20" />
                    <span>Filter Periode Laporan</span>
                </h3>
                <p class="im-card-sub">Pilih rentang tanggal untuk melihat laporan penjualan pada periode tertentu</p>
            </div>
            <span class="im-badge im-badge-primary im-tabular">
                @if ($dateFrom && $dateTo)
                    {{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }} - {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}
                @elseif ($dateFrom)
                    Mulai {{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }}
                @elseif ($dateTo)
                    Sampai {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}
                @else
                    Semua Periode
                @endif
            </span>
        </div>

        <div class="im-card-body">
            <form action="{{ route('reports.index') }}" method="GET" class="im-filter-bar">
                <div class="im-filter-group">
                    <label for="date_from" class="im-label">Tanggal Mulai</label>
                    <input type="date" name="date_from" id="date_from" class="im-input" value="{{ $dateFrom }}">
                </div>

                <div class="im-filter-group">
                    <label for="date_to" class="im-label">Tanggal Akhir</label>
                    <input type="date" name="date_to" id="date_to" class="im-input" value="{{ $dateTo }}">
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="im-btn im-btn-primary">
                        <x-icon name="filter" size="18" />
                        <span>Terapkan Filter</span>
                    </button>
                    <a href="{{ route('reports.index') }}" class="im-btn im-btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </section>

    {{-- STATISTIK PENJUALAN --}}
    <section class="im-stats-grid">
        <article class="im-stat-card">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Pendapatan</span>
                <div class="im-stat-icon"><x-icon name="wallet" size="22" /></div>
            </div>
            <div class="im-stat-value">Rp {{ number_format((float) $totalSales, 0, ',', '.') }}</div>
            <div class="im-stat-note">Total penjualan berhasil pada periode</div>
        </article>

        <article class="im-stat-card is-teal">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Transaksi</span>
                <div class="im-stat-icon"><x-icon name="receipt" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($totalTransactions, 0, ',', '.') }}</div>
            <div class="im-stat-note">Jumlah transaksi berstatus selesai</div>
        </article>

        <article class="im-stat-card is-gold">
            <div class="im-stat-top">
                <span class="im-stat-label">Rata-rata Transaksi</span>
                <div class="im-stat-icon"><x-icon name="trending-up" size="22" /></div>
            </div>
            <div class="im-stat-value">Rp {{ number_format((float) $averageTransaction, 0, ',', '.') }}</div>
            <div class="im-stat-note">Nilai rata-rata per transaksi</div>
        </article>

        <article class="im-stat-card is-navy">
            <div class="im-stat-top">
                <span class="im-stat-label">Produk Terjual</span>
                <div class="im-stat-icon"><x-icon name="package" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($totalItemsSold, 0, ',', '.') }}</div>
            <div class="im-stat-note">Total unit produk terjual</div>
        </article>
    </section>

    <div class="im-section-head">
        <div>
            <h2 class="im-section-title">Visualisasi &amp; Grafik Laporan</h2>
            <p class="im-section-sub">Ringkasan visual produk terlaris dan distribusi kondisi persediaan</p>
        </div>
    </div>

    <div class="im-report-grid-2 no-print">
        <section class="im-card" style="margin-bottom: 0;">
            <div class="im-card-header">
                <div>
                    <h3 class="im-card-title">
                        <x-icon name="bar-chart-3" size="20" />
                        <span>Grafik Pendapatan Produk Terlaris</span>
                    </h3>
                    <p class="im-card-sub">Perbandingan pendapatan 5 produk teratas</p>
                </div>
            </div>
            <div class="im-card-body">
                @if ($bestSellingProducts->isNotEmpty())
                    <div style="position: relative; height: 280px;">
                        <canvas id="reportBestSellingChart"></canvas>
                    </div>
                @else
                    <div class="im-empty">
                        <div class="im-empty-icon"><x-icon name="bar-chart-3" size="26" /></div>
                        <h4>Belum Ada Data Grafik</h4>
                        <p>Grafik akan tampil setelah ada transaksi selesai pada periode ini.</p>
                    </div>
                @endif
            </div>
        </section>

        <section class="im-card" style="margin-bottom: 0;">
            <div class="im-card-header">
                <div>
                    <h3 class="im-card-title">
                        <x-icon name="warehouse" size="20" />
                        <span>Distribusi Kondisi Persediaan</span>
                    </h3>
                    <p class="im-card-sub">Proporsi stok aman, menipis, dan habis</p>
                </div>
            </div>
            <div class="im-card-body">
                <div style="position: relative; height: 280px;">
                    <canvas id="reportStockChart"></canvas>
                </div>
            </div>
        </section>
    </div>

    {{-- PERFORMA BISNIS --}}
    <div class="im-section-head">
        <div>
            <h2 class="im-section-title">Performa Bisnis</h2>
            <p class="im-section-sub">Produk terlaris dan pelanggan dengan kontribusi terbesar</p>
        </div>
    </div>

    <div class="im-report-grid-2">
        {{-- PRODUK TERLARIS --}}
        <section class="im-card" style="margin-bottom: 0;">
            <div class="im-card-header">
                <div>
                    <h3 class="im-card-title">
                        <x-icon name="award" size="20" />
                        <span>Produk Terlaris</span>
                    </h3>
                    <p class="im-card-sub">5 produk dengan penjualan tertinggi</p>
                </div>
                <span class="im-badge im-badge-primary">Top 5</span>
            </div>

            @if ($bestSellingProducts->isNotEmpty())
                <div class="im-table-wrap">
                    <table class="im-table">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Produk</th>
                                <th>Terjual</th>
                                <th>Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bestSellingProducts as $index => $item)
                                <tr>
                                    <td><span class="im-rank-pill">{{ $index + 1 }}</span></td>
                                    <td>
                                        <div style="font-weight: 700;">{{ $item->product?->name ?? 'Produk Tidak Tersedia' }}</div>
                                        <div style="font-size: 0.875rem; color: var(--im-text-muted);">
                                            {{ $item->product?->category?->name ?? '-' }} &middot; {{ $item->product?->product_code ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="im-tabular"><strong>{{ number_format($item->total_quantity, 0, ',', '.') }}</strong> item</td>
                                    <td class="im-tabular"><strong>Rp {{ number_format((float) $item->total_revenue, 0, ',', '.') }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="im-empty">
                    <div class="im-empty-icon"><x-icon name="package" size="26" /></div>
                    <h4>Belum Ada Data Penjualan</h4>
                    <p>Produk terlaris akan muncul setelah transaksi selesai pada periode ini.</p>
                </div>
            @endif
        </section>

        {{-- PELANGGAN TERATAS --}}
        <section class="im-card" style="margin-bottom: 0;">
            <div class="im-card-header">
                <div>
                    <h3 class="im-card-title">
                        <x-icon name="users" size="20" />
                        <span>Pelanggan Teratas</span>
                    </h3>
                    <p class="im-card-sub">Pelanggan dengan total pembelian terbesar</p>
                </div>
                <span class="im-badge im-badge-teal">Top 5</span>
            </div>

            @if ($topCustomers->isNotEmpty())
                <div class="im-table-wrap">
                    <table class="im-table">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Pelanggan</th>
                                <th>Transaksi</th>
                                <th>Total Belanja</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($topCustomers as $index => $customer)
                                <tr>
                                    <td><span class="im-rank-pill">{{ $index + 1 }}</span></td>
                                    <td>
                                        <div style="font-weight: 700;">{{ $customer->name }}</div>
                                        <div style="font-size: 0.875rem; color: var(--im-text-muted);" class="im-tabular">{{ $customer->customer_code }}</div>
                                    </td>
                                    <td class="im-tabular"><strong>{{ number_format($customer->completed_transactions_count, 0, ',', '.') }}</strong></td>
                                    <td class="im-tabular"><strong>Rp {{ number_format((float) ($customer->completed_sales_total ?? 0), 0, ',', '.') }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="im-empty">
                    <div class="im-empty-icon"><x-icon name="users" size="26" /></div>
                    <h4>Belum Ada Pelanggan Teratas</h4>
                    <p>Data pelanggan akan muncul setelah pelanggan terdaftar melakukan transaksi.</p>
                </div>
            @endif
        </section>
    </div>

    {{-- KONDISI PERSEDIAAN --}}
    <div class="im-section-head">
        <div>
            <h2 class="im-section-title">Kondisi Persediaan</h2>
            <p class="im-section-sub">Status stok produk aktif IntanMitha Collection saat ini</p>
        </div>
    </div>

    <section class="im-stats-grid">
        <article class="im-stat-card is-navy">
            <div class="im-stat-top">
                <span class="im-stat-label">Produk Aktif</span>
                <div class="im-stat-icon"><x-icon name="package" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($totalProducts, 0, ',', '.') }}</div>
            <div class="im-stat-note">Total produk aktif dikelola</div>
        </article>

        <article class="im-stat-card is-teal">
            <div class="im-stat-top">
                <span class="im-stat-label">Stok Aman</span>
                <div class="im-stat-icon"><x-icon name="check-circle-2" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($safeStockProducts, 0, ',', '.') }}</div>
            <div class="im-stat-note">Di atas batas minimum</div>
        </article>

        <article class="im-stat-card is-gold">
            <div class="im-stat-top">
                <span class="im-stat-label">Stok Menipis</span>
                <div class="im-stat-icon"><x-icon name="alert-triangle" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($lowStockProducts, 0, ',', '.') }}</div>
            <div class="im-stat-note">Perlu segera restok</div>
        </article>

        <article class="im-stat-card is-danger">
            <div class="im-stat-top">
                <span class="im-stat-label">Stok Habis</span>
                <div class="im-stat-icon"><x-icon name="alert-circle" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($outOfStockProducts, 0, ',', '.') }}</div>
            <div class="im-stat-note">Stok sama dengan nol</div>
        </article>
    </section>

    <section class="im-card">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="alert-triangle" size="20" />
                    <span>Produk yang Perlu Perhatian</span>
                </h3>
                <p class="im-card-sub">Produk dengan stok menipis atau habis</p>
            </div>
            <span class="im-badge im-badge-warning">Maks. 10 Produk</span>
        </div>

        @if ($stockAttentionProducts->isNotEmpty())
            <div class="im-table-wrap">
                <table class="im-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Stok Saat Ini</th>
                            <th>Minimum</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($stockAttentionProducts as $product)
                            <tr>
                                <td>
                                    <div style="font-weight: 700;">{{ $product->name }}</div>
                                    <div style="font-size: 0.875rem; color: var(--im-text-muted);" class="im-tabular">{{ $product->product_code }}</div>
                                </td>
                                <td>{{ $product->category?->name ?? '-' }}</td>
                                <td class="im-tabular"><strong>{{ $product->stock }}</strong> unit</td>
                                <td class="im-tabular">{{ $product->minimum_stock }} unit</td>
                                <td>
                                    @if ($product->stock == 0)
                                        <span class="im-badge im-badge-danger">Stok Habis</span>
                                    @else
                                        <span class="im-badge im-badge-warning">Stok Menipis</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="im-empty">
                <div class="im-empty-icon"><x-icon name="check-circle-2" size="26" /></div>
                <h4>Kondisi Stok Aman</h4>
                <p>Tidak ada produk aktif dengan stok menipis maupun habis.</p>
            </div>
        @endif
    </section>

    {{-- TRANSAKSI TERBARU --}}
    <section class="im-card">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="receipt" size="20" />
                    <span>Transaksi Terbaru</span>
                </h3>
                <p class="im-card-sub">
                    {{ $isAdmin
                        ? '5 transaksi berhasil terbaru pada periode laporan yang dipilih'
                        : '5 transaksi berhasil terbaru milik Anda pada periode laporan' }}
                </p>
            </div>
        </div>

        @if ($recentSales->isNotEmpty())
            <div class="im-table-wrap">
                <table class="im-table">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Produk</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="no-print">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentSales as $sale)
                            <tr>
                                <td class="im-tabular"><strong>{{ $sale->invoice_number }}</strong></td>
                                <td class="im-tabular">
                                    <div>{{ $sale->sale_date->format('d M Y') }}</div>
                                    <div style="font-size: 0.875rem; color: var(--im-text-muted);">{{ $sale->sale_date->format('H:i') }} WIB</div>
                                </td>
                                <td>
                                    <div style="font-weight: 700;">{{ $sale->customer?->name ?? 'Pelanggan Umum' }}</div>
                                    <div style="font-size: 0.875rem; color: var(--im-text-muted);">{{ $sale->customer?->customer_code ?? 'Non-Member' }}</div>
                                </td>
                                <td class="im-tabular">{{ $sale->items_count }} jenis</td>
                                <td class="im-tabular"><strong>Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</strong></td>
                                <td><span class="im-badge im-badge-success">Selesai</span></td>
                                <td class="no-print">
                                    <a href="{{ route('sales.show', $sale) }}" class="im-btn im-btn-secondary im-btn-sm">
                                        <x-icon name="eye" size="16" />
                                        <span>Lihat Detail</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="im-empty">
                <div class="im-empty-icon"><x-icon name="receipt" size="26" /></div>
                <h4>Tidak Ada Transaksi</h4>
                <p>Belum terdapat transaksi penjualan berhasil pada periode laporan yang dipilih.</p>
            </div>
        @endif
    </section>

    <div class="im-report-footnote">
        <x-icon name="info" size="22" />
        <div>
            Data penjualan dalam laporan hanya menghitung transaksi berstatus <strong>Selesai</strong>.
            @if ($isAdmin)
                Laporan ini mencakup transaksi seluruh Admin dan Petugas.
            @else
                Laporan penjualan, produk terlaris, dan pelanggan teratas hanya mencakup transaksi milik Anda.
            @endif
            Transaksi yang dibatalkan tidak dimasukkan ke dalam perhitungan pendapatan.
        </div>
    </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') return;

    const bestCanvas = document.getElementById('reportBestSellingChart');
    if (bestCanvas) {
        const labels = @json($bestSellingProducts->map(fn($item) => \Illuminate\Support\Str::limit($item->product?->name ?? 'Produk', 18))->values());
        const revenues = @json($bestSellingProducts->map(fn($item) => (float) $item->total_revenue)->values());

        new Chart(bestCanvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: revenues,
                    backgroundColor: '#6b2447',
                    borderRadius: 8,
                    maxBarThickness: 46
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#260d1b',
                        titleFont: { size: 14, weight: '700' },
                        bodyFont: { size: 14 },
                        padding: 12,
                        callbacks: {
                            label: (ctx) => 'Rp ' + Number(ctx.raw || 0).toLocaleString('id-ID')
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#463845', font: { size: 13, weight: '600' } }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#efe8ed' },
                        ticks: {
                            color: '#463845',
                            font: { size: 13, weight: '600' },
                            callback: (val) => 'Rp ' + Number(val).toLocaleString('id-ID')
                        }
                    }
                }
            }
        });
    }

    const stockCanvas = document.getElementById('reportStockChart');
    if (stockCanvas) {
        new Chart(stockCanvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Stok Aman', 'Stok Menipis', 'Stok Habis'],
                datasets: [{
                    data: [{{ (int) $safeStockProducts }}, {{ (int) $lowStockProducts }}, {{ (int) $outOfStockProducts }}],
                    backgroundColor: ['#0f766e', '#c9923b', '#be123c'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#1f1722',
                            padding: 16,
                            font: { size: 14, weight: '700' }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#260d1b',
                        titleFont: { size: 14, weight: '700' },
                        bodyFont: { size: 14 },
                        padding: 12
                    }
                }
            }
        });
    }
});
</script>
@endpush
