@extends('layouts.app')

@section('title', 'Produk | InoMitha')
@section('page-title', 'Produk & Kategori')
@section('page-subtitle', 'Kelola katalog produk IntanMitha Collection')

@push('styles')
<style>
    .im-module-tabs {
        display: inline-flex;
        gap: 8px;
        padding: 6px;
        margin-bottom: 22px;
        border-radius: 14px;
        background: var(--im-surface);
        border: 1px solid var(--im-border);
        box-shadow: var(--im-shadow-xs);
    }

    .im-module-tab {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 10px;
        font-size: var(--im-fs-btn);
        font-weight: 700;
        color: var(--im-text-secondary);
        transition: var(--im-transition);
    }

    .im-module-tab:hover {
        background: var(--im-surface-hover);
        color: var(--im-primary);
    }

    .im-module-tab.active {
        background: var(--im-primary);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(107, 36, 71, 0.22);
    }
</style>
@endpush

@section('content')

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="package" size="16" />
                <span>Product Management</span>
            </div>
            <h1 class="im-hero-title">Katalog Produk IntanMitha</h1>
            <p class="im-hero-desc">
                Pantau dan kelola daftar produk, kategori, harga jual, status aktif,
                serta kondisi persediaan IntanMitha Collection.
            </p>
        </div>

        @if (auth()->user()->isAdmin())
            <div class="im-hero-actions">
                <a href="{{ route('products.create') }}" class="im-btn im-btn-hero">
                    <x-icon name="plus" size="18" />
                    <span>Tambah Produk</span>
                </a>
            </div>
        @endif
    </section>

    @if (auth()->user()->isAdmin())
        <div class="im-module-tabs">
            <a href="{{ route('categories.index') }}" class="im-module-tab">
                <x-icon name="tags" size="18" />
                <span>Kategori</span>
            </a>
            <a href="{{ route('products.index') }}" class="im-module-tab active">
                <x-icon name="package" size="18" />
                <span>Produk</span>
            </a>
        </div>
    @endif

    <section class="im-stats-grid">
        <article class="im-stat-card">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Produk</span>
                <div class="im-stat-icon"><x-icon name="package" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($totalProducts, 0, ',', '.') }}</div>
            <div class="im-stat-note">Seluruh produk terdaftar</div>
        </article>

        <article class="im-stat-card is-teal">
            <div class="im-stat-top">
                <span class="im-stat-label">Produk Aktif</span>
                <div class="im-stat-icon"><x-icon name="check-circle-2" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($activeProducts, 0, ',', '.') }}</div>
            <div class="im-stat-note">Tersedia untuk dijual</div>
        </article>

        <article class="im-stat-card is-gold">
            <div class="im-stat-top">
                <span class="im-stat-label">Stok Menipis</span>
                <div class="im-stat-icon"><x-icon name="alert-triangle" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($lowStockProducts, 0, ',', '.') }}</div>
            <div class="im-stat-note">Perlu segera restok</div>
        </article>

        <article class="im-stat-card is-navy">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Unit Stok</span>
                <div class="im-stat-icon"><x-icon name="layers" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($totalStock, 0, ',', '.') }}</div>
            <div class="im-stat-note">Akumulasi stok seluruh produk</div>
        </article>
    </section>

    <section class="im-card">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="filter" size="20" />
                    <span>Pencarian &amp; Filter Produk</span>
                </h3>
                <p class="im-card-sub">Temukan produk berdasarkan nama, kode, kategori, status, atau kondisi stok</p>
            </div>
            <span class="im-badge im-badge-primary im-tabular">
                {{ number_format($products->total(), 0, ',', '.') }} Produk
            </span>
        </div>

        <div class="im-card-body" style="border-bottom: 1px solid var(--im-border);">
            <form action="{{ route('products.index') }}" method="GET" class="im-filter-bar">
                <div class="im-filter-group">
                    <label for="search" class="im-label">Cari Produk</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        class="im-input"
                        value="{{ $search }}"
                        placeholder="Kode, nama, atau kategori..."
                        autocomplete="off"
                    >
                </div>

                <div class="im-filter-group">
                    <label for="category" class="im-label">Kategori</label>
                    <select id="category" name="category" class="im-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) $categoryId === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="im-filter-group">
                    <label for="status" class="im-label">Status</label>
                    <select id="status" name="status" class="im-select">
                        <option value="">Semua Status</option>
                        <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div class="im-filter-group">
                    <label for="stock_status" class="im-label">Kondisi Stok</label>
                    <select id="stock_status" name="stock_status" class="im-select">
                        <option value="">Semua Stok</option>
                        <option value="safe" {{ $stockStatus === 'safe' ? 'selected' : '' }}>Stok Aman</option>
                        <option value="low" {{ $stockStatus === 'low' ? 'selected' : '' }}>Stok Menipis</option>
                    </select>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="im-btn im-btn-primary">
                        <x-icon name="search" size="18" />
                        <span>Terapkan</span>
                    </button>
                    @if ($search || $categoryId || $status || $stockStatus)
                        <a href="{{ route('products.index') }}" class="im-btn im-btn-secondary">Reset</a>
                    @endif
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
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Minimum</th>
                            <th>Status</th>
                            <th>Aksi</th>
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
                                    <strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                                </td>
                                <td class="im-tabular">
                                    @if ($product->stock <= 0)
                                        <span class="im-badge im-badge-danger">Habis (0)</span>
                                    @elseif ($product->stock <= $product->minimum_stock)
                                        <span class="im-badge im-badge-warning">{{ number_format($product->stock, 0, ',', '.') }} unit</span>
                                    @else
                                        <span class="im-badge im-badge-success">{{ number_format($product->stock, 0, ',', '.') }} unit</span>
                                    @endif
                                </td>
                                <td class="im-tabular">{{ number_format($product->minimum_stock, 0, ',', '.') }} unit</td>
                                <td>
                                    @if ($product->is_active)
                                        <span class="im-badge im-badge-teal">Aktif</span>
                                    @else
                                        <span class="im-badge im-badge-neutral">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="im-table-actions">
                                        <a href="{{ route('products.show', $product) }}" class="im-btn im-btn-secondary im-btn-sm">
                                            <x-icon name="eye" size="16" />
                                            <span>Detail</span>
                                        </a>
                                        @if (auth()->user()->isAdmin())
                                            <a href="{{ route('products.edit', $product) }}" class="im-btn im-btn-secondary im-btn-sm">
                                                <x-icon name="pencil" size="16" />
                                                <span>Edit</span>
                                            </a>
                                            <button
                                                type="button"
                                                class="im-btn im-btn-danger im-btn-sm delete-product-button"
                                                data-product-name="{{ $product->name }}"
                                                data-delete-url="{{ route('products.destroy', $product) }}"
                                            >
                                                <x-icon name="trash-2" size="16" />
                                                <span>Hapus</span>
                                            </button>
                                        @endif
                                    </div>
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
                <div class="im-empty-icon"><x-icon name="package" size="26" /></div>
                <h4>Produk Tidak Ditemukan</h4>
                <p>Belum ada produk atau tidak ada hasil yang sesuai dengan filter Anda.</p>
            </div>
        @endif
    </section>

    @if (auth()->user()->isAdmin())
        <div class="im-modal-overlay" id="deleteProductModal" aria-hidden="true">
            <div class="im-modal" role="dialog" aria-modal="true" aria-labelledby="deleteProductTitle">
                <button type="button" class="im-modal-close" id="closeDeleteProductModal" aria-label="Tutup">
                    <x-icon name="x" size="18" />
                </button>
                <div class="im-modal-icon" style="background: linear-gradient(135deg, var(--im-danger), #e11d48);">
                    <x-icon name="trash-2" size="24" />
                </div>
                <h3 class="im-modal-title" id="deleteProductTitle">Hapus Produk?</h3>
                <p class="im-modal-desc">
                    Apakah Anda yakin ingin menghapus produk <strong id="deleteProductName">ini</strong>?
                </p>
                <form id="deleteProductForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="im-modal-actions">
                        <button type="button" class="im-btn im-btn-secondary" id="cancelDeleteProduct">Batal</button>
                        <button type="submit" class="im-btn im-btn-danger" style="background: var(--im-danger); color: #fff;">
                            <x-icon name="trash-2" size="18" />
                            <span>Ya, Hapus</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

@endsection

@push('scripts')
@if (auth()->user()->isAdmin())
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('deleteProductModal');
    const form = document.getElementById('deleteProductForm');
    const nameEl = document.getElementById('deleteProductName');
    const closeBtn = document.getElementById('closeDeleteProductModal');
    const cancelBtn = document.getElementById('cancelDeleteProduct');

    function closeModal() {
        if (!modal) return;
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('.delete-product-button').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!modal || !form) return;
            form.setAttribute('action', btn.dataset.deleteUrl);
            if (nameEl) nameEl.textContent = btn.dataset.productName;
            modal.classList.add('show');
            modal.setAttribute('aria-hidden', 'false');
        });
    });

    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
    }
});
</script>
@endif
@endpush
