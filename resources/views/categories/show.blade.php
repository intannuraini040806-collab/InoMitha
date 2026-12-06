@extends('layouts.app')

@section('title', 'Detail Kategori | InoMitha')
@section('page-title', 'Detail Kategori')
@section('page-subtitle', 'Informasi kategori dan daftar produk terkait')

@section('content')

    <nav class="im-breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('categories.index') }}">Produk &amp; Kategori</a>
        <span>/</span>
        <span>{{ $category->name }}</span>
    </nav>

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="tags" size="16" />
                <span>CATEGORY #{{ str_pad($category->id, 3, '0', STR_PAD_LEFT) }}</span>
            </div>
            <h1 class="im-hero-title">{{ $category->name }}</h1>
            <p class="im-hero-desc">
                {{ $category->description ?: 'Kategori produk IntanMitha Collection.' }}
            </p>
        </div>

        <div class="im-hero-actions">
            <a href="{{ route('categories.index') }}" class="im-btn im-btn-hero-outline">
                <x-icon name="arrow-left" size="18" />
                <span>Daftar Kategori</span>
            </a>
            <a href="{{ route('categories.edit', $category) }}" class="im-btn im-btn-hero">
                <x-icon name="pencil" size="18" />
                <span>Edit Kategori</span>
            </a>
        </div>
    </section>

    <section class="im-stats-grid im-stats-grid-3">
        <article class="im-stat-card">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Produk</span>
                <div class="im-stat-icon"><x-icon name="package" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($totalProducts, 0, ',', '.') }}</div>
            <div class="im-stat-note">Seluruh produk pada kategori ini</div>
        </article>

        <article class="im-stat-card is-teal">
            <div class="im-stat-top">
                <span class="im-stat-label">Produk Aktif</span>
                <div class="im-stat-icon"><x-icon name="check-circle-2" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($activeProducts, 0, ',', '.') }}</div>
            <div class="im-stat-note">Produk yang sedang aktif dijual</div>
        </article>

        <article class="im-stat-card is-gold">
            <div class="im-stat-top">
                <span class="im-stat-label">Stok Menipis</span>
                <div class="im-stat-icon"><x-icon name="alert-triangle" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($lowStockProducts, 0, ',', '.') }}</div>
            <div class="im-stat-note">Perlu segera restok</div>
        </article>
    </section>

    <section class="im-card">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="package" size="20" />
                    <span>Produk dalam Kategori</span>
                </h3>
                <p class="im-card-sub">Daftar produk yang terhubung dengan kategori {{ $category->name }}</p>
            </div>
            <span class="im-badge im-badge-primary im-tabular">{{ number_format($totalProducts, 0, ',', '.') }} Produk</span>
        </div>

        @if ($category->products->count() > 0)
            <div class="im-table-wrap">
                <table class="im-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($category->products as $product)
                            <tr>
                                <td>
                                    <div style="font-weight: 700;">{{ $product->name }}</div>
                                    <div style="font-size: 0.875rem; color: var(--im-text-muted);" class="im-tabular">{{ $product->product_code }}</div>
                                </td>
                                <td class="im-tabular"><strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong></td>
                                <td>
                                    @if ($product->stock <= 0)
                                        <span class="im-badge im-badge-danger im-tabular">Habis (0)</span>
                                    @elseif ($product->stock <= $product->minimum_stock)
                                        <span class="im-badge im-badge-warning im-tabular">{{ number_format($product->stock, 0, ',', '.') }} unit</span>
                                    @else
                                        <span class="im-badge im-badge-success im-tabular">{{ number_format($product->stock, 0, ',', '.') }} unit</span>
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
        @else
            <div class="im-empty">
                <div class="im-empty-icon"><x-icon name="package" size="26" /></div>
                <h4>Belum Ada Produk</h4>
                <p>Belum ada produk yang terhubung dengan kategori {{ $category->name }}.</p>
            </div>
        @endif
    </section>

@endsection
