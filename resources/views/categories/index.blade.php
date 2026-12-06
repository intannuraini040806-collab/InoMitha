@extends('layouts.app')

@section('title', 'Kategori Produk | InoMitha')
@section('page-title', 'Produk & Kategori')
@section('page-subtitle', 'Kelola kategori produk IntanMitha Collection')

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
                <x-icon name="tags" size="16" />
                <span>Product Management</span>
            </div>
            <h1 class="im-hero-title">Kelola Kategori Produk</h1>
            <p class="im-hero-desc">
                Atur pengelompokan produk IntanMitha Collection agar katalog,
                persediaan, penjualan, dan laporan lebih terstruktur.
            </p>
        </div>

        <div class="im-hero-actions">
            <a href="{{ route('categories.create') }}" class="im-btn im-btn-hero">
                <x-icon name="plus" size="18" />
                <span>Tambah Kategori</span>
            </a>
        </div>
    </section>

    <div class="im-module-tabs">
        <a href="{{ route('categories.index') }}" class="im-module-tab active">
            <x-icon name="tags" size="18" />
            <span>Kategori</span>
        </a>
        <a href="{{ route('products.index') }}" class="im-module-tab">
            <x-icon name="package" size="18" />
            <span>Produk</span>
        </a>
    </div>

    <section class="im-stats-grid im-stats-grid-3">
        <article class="im-stat-card">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Kategori</span>
                <div class="im-stat-icon"><x-icon name="tags" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($totalCategories, 0, ',', '.') }}</div>
            <div class="im-stat-note">Kategori produk terdaftar</div>
        </article>

        <article class="im-stat-card is-teal">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Produk</span>
                <div class="im-stat-icon"><x-icon name="package" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($totalProducts, 0, ',', '.') }}</div>
            <div class="im-stat-note">Produk terhubung ke kategori</div>
        </article>

        <article class="im-stat-card is-gold">
            <div class="im-stat-top">
                <span class="im-stat-label">Status Modul</span>
                <div class="im-stat-icon"><x-icon name="check-circle-2" size="22" /></div>
            </div>
            <div class="im-stat-value">Aktif</div>
            <div class="im-stat-note">Katalog siap dikelola</div>
        </article>
    </section>

    <section class="im-card">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="tags" size="20" />
                    <span>Daftar Kategori</span>
                </h3>
                <p class="im-card-sub">Kelola kategori untuk mengelompokkan produk IntanMitha Collection</p>
            </div>

            <form action="{{ route('categories.index') }}" method="GET" class="im-filter-bar">
                <div style="min-width: 260px;">
                    <input
                        type="text"
                        name="search"
                        class="im-input"
                        value="{{ $search }}"
                        placeholder="Cari nama atau deskripsi kategori..."
                        autocomplete="off"
                    >
                </div>
                <button type="submit" class="im-btn im-btn-primary">
                    <x-icon name="search" size="18" />
                    <span>Cari</span>
                </button>
                @if ($search)
                    <a href="{{ route('categories.index') }}" class="im-btn im-btn-secondary">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        @if ($search)
            <div style="padding: 14px 24px; background: var(--im-primary-light); border-bottom: 1px solid var(--im-border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                <span>Hasil pencarian untuk <strong>"{{ $search }}"</strong></span>
                <span class="im-badge im-badge-primary im-tabular">{{ number_format($categories->total(), 0, ',', '.') }} kategori ditemukan</span>
            </div>
        @endif

        @if ($categories->count() > 0)
            <div class="im-table-wrap">
                <table class="im-table">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Produk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div class="im-avatar">
                                            {{ strtoupper(substr($category->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 700;">{{ $category->name }}</div>
                                            <div style="font-size: 0.875rem; color: var(--im-text-muted);" class="im-tabular">
                                                CATEGORY #{{ str_pad($category->id, 3, '0', STR_PAD_LEFT) }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td style="max-width: 380px;">
                                    {{ $category->description ?: 'Belum ada deskripsi kategori' }}
                                </td>
                                <td>
                                    @if ($category->products_count > 0)
                                        <span class="im-badge im-badge-teal im-tabular">
                                            {{ number_format($category->products_count, 0, ',', '.') }} produk
                                        </span>
                                    @else
                                        <span class="im-badge im-badge-neutral">Belum ada produk</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="im-table-actions">
                                        <a href="{{ route('categories.show', $category) }}" class="im-btn im-btn-secondary im-btn-sm">
                                            <x-icon name="eye" size="16" />
                                            <span>Detail</span>
                                        </a>
                                        <a href="{{ route('categories.edit', $category) }}" class="im-btn im-btn-secondary im-btn-sm">
                                            <x-icon name="pencil" size="16" />
                                            <span>Edit</span>
                                        </a>
                                        <button
                                            type="button"
                                            class="im-btn im-btn-danger im-btn-sm delete-category-button"
                                            data-category-name="{{ $category->name }}"
                                            data-delete-url="{{ route('categories.destroy', $category) }}"
                                        >
                                            <x-icon name="trash-2" size="16" />
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($categories->hasPages())
                <div class="im-pagination">
                    {{ $categories->links() }}
                </div>
            @endif
        @else
            <div class="im-empty">
                <div class="im-empty-icon"><x-icon name="tags" size="26" /></div>
                <h4>Kategori Tidak Ditemukan</h4>
                <p>Belum ada kategori produk atau tidak ada hasil yang cocok dengan pencarian Anda.</p>
                <a href="{{ route('categories.create') }}" class="im-btn im-btn-primary">
                    <x-icon name="plus" size="18" />
                    <span>Tambah Kategori Baru</span>
                </a>
            </div>
        @endif
    </section>

    <div class="im-modal-overlay" id="deleteCategoryModal" aria-hidden="true">
        <div class="im-modal" role="dialog" aria-modal="true" aria-labelledby="deleteCategoryTitle">
            <button type="button" class="im-modal-close" id="closeDeleteCategoryModal" aria-label="Tutup">
                <x-icon name="x" size="18" />
            </button>
            <div class="im-modal-icon" style="background: linear-gradient(135deg, var(--im-danger), #e11d48);">
                <x-icon name="trash-2" size="24" />
            </div>
            <h3 class="im-modal-title" id="deleteCategoryTitle">Hapus Kategori?</h3>
            <p class="im-modal-desc">
                Apakah Anda yakin ingin menghapus kategori <strong id="deleteCategoryName">ini</strong>?
            </p>
            <form id="deleteCategoryForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="im-modal-actions">
                    <button type="button" class="im-btn im-btn-secondary" id="cancelDeleteCategory">Batal</button>
                    <button type="submit" class="im-btn im-btn-danger" style="background: var(--im-danger); color: #fff;">
                        <x-icon name="trash-2" size="18" />
                        <span>Ya, Hapus</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('deleteCategoryModal');
    const form = document.getElementById('deleteCategoryForm');
    const nameEl = document.getElementById('deleteCategoryName');
    const closeBtn = document.getElementById('closeDeleteCategoryModal');
    const cancelBtn = document.getElementById('cancelDeleteCategory');

    function closeModal() {
        if (!modal) return;
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('.delete-category-button').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!modal || !form) return;
            form.setAttribute('action', btn.dataset.deleteUrl);
            if (nameEl) nameEl.textContent = btn.dataset.categoryName;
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
@endpush
