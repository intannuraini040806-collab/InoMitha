@extends('layouts.app')

@section('title', 'Detail Produk | InoMitha')
@section('page-title', 'Detail Produk')
@section('page-subtitle', 'Informasi lengkap, stok, dan performa penjualan produk')

@section('content')

    <nav class="im-breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('products.index') }}">Produk</a>
        <span>/</span>
        <span>{{ $product->product_code }}</span>
    </nav>

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="package" size="16" />
                <span>{{ $product->product_code }} &middot; {{ $product->category->name ?? 'Tanpa Kategori' }}</span>
            </div>
            <h1 class="im-hero-title">{{ $product->name }}</h1>
            <p class="im-hero-desc">
                Status: {{ $product->is_active ? 'Produk Aktif (Siap Dijual)' : 'Produk Nonaktif' }}
            </p>
        </div>

        <div class="im-hero-actions">
            <a href="{{ route('products.index') }}" class="im-btn im-btn-hero-outline">
                <x-icon name="arrow-left" size="18" />
                <span>Kembali</span>
            </a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('products.edit', $product) }}" class="im-btn im-btn-hero">
                    <x-icon name="pencil" size="18" />
                    <span>Edit Produk</span>
                </a>
            @endif
        </div>
    </section>

    <section class="im-stats-grid">
        <article class="im-stat-card">
            <div class="im-stat-top">
                <span class="im-stat-label">Harga Produk</span>
                <div class="im-stat-icon"><x-icon name="tags" size="22" /></div>
            </div>
            <div class="im-stat-value">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
            <div class="im-stat-note">Harga jual saat ini</div>
        </article>

        <article class="im-stat-card is-gold">
            <div class="im-stat-top">
                <span class="im-stat-label">Stok Tersedia</span>
                <div class="im-stat-icon"><x-icon name="warehouse" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($product->stock, 0, ',', '.') }} unit</div>
            <div class="im-stat-note">Minimum stok: {{ number_format($product->minimum_stock, 0, ',', '.') }} unit</div>
        </article>

        <article class="im-stat-card is-teal">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Terjual</span>
                <div class="im-stat-icon"><x-icon name="shopping-bag" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($totalSold, 0, ',', '.') }} unit</div>
            <div class="im-stat-note">Dari transaksi selesai</div>
        </article>

        <article class="im-stat-card is-navy">
            <div class="im-stat-top">
                <span class="im-stat-label">Nilai Penjualan</span>
                <div class="im-stat-icon"><x-icon name="wallet" size="22" /></div>
            </div>
            <div class="im-stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <div class="im-stat-note">Akumulasi penjualan produk</div>
        </article>
    </section>

    <section class="im-card">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="info" size="20" />
                    <span>Informasi Produk</span>
                </h3>
                <p class="im-card-sub">Detail spesifikasi produk yang tersimpan di sistem</p>
            </div>
        </div>
        <div class="im-card-body">
            <div class="im-form-grid">
                <div>
                    <div class="im-label" style="color: var(--im-text-muted);">Kode Produk</div>
                    <div class="im-tabular" style="font-size: 1.125rem; font-weight: 800; margin-top: 4px;">{{ $product->product_code }}</div>
                </div>
                <div>
                    <div class="im-label" style="color: var(--im-text-muted);">Nama Produk</div>
                    <div style="font-size: 1.125rem; font-weight: 800; margin-top: 4px;">{{ $product->name }}</div>
                </div>
                <div>
                    <div class="im-label" style="color: var(--im-text-muted);">Kategori</div>
                    <div style="margin-top: 6px;">
                        <span class="im-badge im-badge-primary">{{ $product->category->name ?? '-' }}</span>
                    </div>
                </div>
                <div>
                    <div class="im-label" style="color: var(--im-text-muted);">Status Produk</div>
                    <div style="margin-top: 6px;">
                        @if ($product->is_active)
                            <span class="im-badge im-badge-teal">Aktif</span>
                        @else
                            <span class="im-badge im-badge-neutral">Nonaktif</span>
                        @endif
                    </div>
                </div>
                <div>
                    <div class="im-label" style="color: var(--im-text-muted);">Kondisi Stok</div>
                    <div style="margin-top: 6px;">
                        @if ($product->stock <= 0)
                            <span class="im-badge im-badge-danger">Stok Habis</span>
                        @elseif ($product->stock <= $product->minimum_stock)
                            <span class="im-badge im-badge-warning">Stok Menipis</span>
                        @else
                            <span class="im-badge im-badge-success">Stok Aman</span>
                        @endif
                    </div>
                </div>
                <div>
                    <div class="im-label" style="color: var(--im-text-muted);">Terakhir Diperbarui</div>
                    <div class="im-tabular" style="font-size: 1rem; font-weight: 600; margin-top: 4px;">
                        {{ $product->updated_at?->format('d M Y, H:i') ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
