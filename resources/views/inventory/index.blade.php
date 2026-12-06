@extends('layouts.app')

@section('title', 'Persediaan | InoMitha')
@section('page-title', 'Persediaan')
@section('page-subtitle', 'Pantau dan kelola persediaan produk IntanMitha Collection')

@section('content')

    <nav class="im-breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <span>Persediaan</span>
    </nav>

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="warehouse" size="16" />
                <span>Inventory Management</span>
            </div>
            <h1 class="im-hero-title">Kelola Persediaan</h1>
            <p class="im-hero-desc">
                Pantau ketersediaan produk IntanMitha Collection, identifikasi stok menipis
                atau habis, dan catat pergerakan stok masuk serta stok keluar.
            </p>
        </div>

        <div class="im-hero-actions">
            <a href="{{ route('inventory.stock-out.create') }}" class="im-btn im-btn-hero-outline">
                <x-icon name="package-minus" size="18" />
                <span>Stok Keluar</span>
            </a>
            <a href="{{ route('inventory.stock-in.create') }}" class="im-btn im-btn-hero">
                <x-icon name="package-plus" size="18" />
                <span>Stok Masuk</span>
            </a>
        </div>
    </section>

    <section class="im-stats-grid">
        <article class="im-stat-card">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Produk</span>
                <div class="im-stat-icon"><x-icon name="package" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($totalProducts, 0, ',', '.') }}</div>
            <div class="im-stat-note">Produk terdaftar</div>
        </article>

        <article class="im-stat-card is-teal">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Unit Stok</span>
                <div class="im-stat-icon"><x-icon name="layers" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($totalStock, 0, ',', '.') }}</div>
            <div class="im-stat-note">Seluruh unit tersedia</div>
        </article>

        <article class="im-stat-card is-gold">
            <div class="im-stat-top">
                <span class="im-stat-label">Stok Menipis</span>
                <div class="im-stat-icon"><x-icon name="alert-triangle" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($lowStockProducts, 0, ',', '.') }}</div>
            <div class="im-stat-note">Produk perlu restok</div>
        </article>

        <article class="im-stat-card is-danger">
            <div class="im-stat-top">
                <span class="im-stat-label">Stok Habis</span>
                <div class="im-stat-icon"><x-icon name="alert-circle" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($outOfStockProducts, 0, ',', '.') }}</div>
            <div class="im-stat-note">Produk tanpa persediaan</div>
        </article>
    </section>

    <section class="im-card">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="warehouse" size="20" />
                    <span>Daftar Persediaan Produk</span>
                </h3>
                <p class="im-card-sub">Kondisi stok seluruh produk IntanMitha Collection</p>
            </div>
            <a href="{{ route('inventory.history') }}" class="im-btn im-btn-secondary im-btn-sm">
                <x-icon name="history" size="17" />
                <span>Riwayat Stok</span>
            </a>
        </div>

        <div class="im-card-body" style="border-bottom: 1px solid var(--im-border);">
            <form action="{{ route('inventory.index') }}" method="GET" class="im-filter-bar">
                <div class="im-filter-group">
                    <label for="search" class="im-label">Cari Produk</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        class="im-input"
                        placeholder="Cari kode, nama, atau kategori produk..."
                    >
                </div>

                <div class="im-filter-group">
                    <label for="stock_status" class="im-label">Kondisi Stok</label>
                    <select name="stock_status" id="stock_status" class="im-select">
                        <option value="">Semua Kondisi Stok</option>
                        <option value="safe" {{ $stockStatus === 'safe' ? 'selected' : '' }}>Stok Aman</option>
                        <option value="low" {{ $stockStatus === 'low' ? 'selected' : '' }}>Stok Menipis</option>
                        <option value="out" {{ $stockStatus === 'out' ? 'selected' : '' }}>Stok Habis</option>
                    </select>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="im-btn im-btn-primary">
                        <x-icon name="search" size="18" />
                        <span>Terapkan</span>
                    </button>
                    <a href="{{ route('inventory.index') }}" class="im-btn im-btn-secondary">Reset</a>
                </div>
            </form>
        </div>

        @if ($products->count() > 0)
            <div class="im-table-wrap">
                <table class="im-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Stok Saat Ini</th>
                            <th>Minimum Stok</th>
                            <th>Kondisi</th>
                            <th>Status Produk</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div class="im-avatar">
                                            {{ strtoupper(substr($product->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 700;">{{ $product->name }}</div>
                                            <div style="font-size: 0.875rem; color: var(--im-text-muted);" class="im-tabular">
                                                {{ $product->product_code }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="im-badge im-badge-primary">{{ $product->category->name ?? '-' }}</span>
                                </td>
                                <td class="im-tabular">
                                    <strong>{{ number_format($product->stock, 0, ',', '.') }} unit</strong>
                                </td>
                                <td class="im-tabular">{{ number_format($product->minimum_stock, 0, ',', '.') }} unit</td>
                                <td>
                                    @if ($product->stock <= 0)
                                        <span class="im-badge im-badge-danger">Stok Habis</span>
                                    @elseif ($product->stock <= $product->minimum_stock)
                                        <span class="im-badge im-badge-warning">Stok Menipis</span>
                                    @else
                                        <span class="im-badge im-badge-success">Stok Aman</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($product->is_active)
                                        <span class="im-badge im-badge-teal">Aktif</span>
                                    @else
                                        <span class="im-badge im-badge-neutral">Nonaktif</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($products->hasPages())
                <div class="im-pagination">
                    {{ $products->links() }}
                </div>
            @endif
        @else
            <div class="im-empty">
                <div class="im-empty-icon"><x-icon name="warehouse" size="26" /></div>
                <h4>Data Persediaan Tidak Ditemukan</h4>
                <p>Tidak ada produk yang cocok dengan filter kondisi stok saat ini.</p>
            </div>
        @endif
    </section>

@endsection
