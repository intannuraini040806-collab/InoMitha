@extends('layouts.app')

@section('title', 'Stok Masuk | InoMitha')
@section('page-title', 'Stok Masuk')
@section('page-subtitle', 'Catat penambahan stok produk IntanMitha Collection')

@push('styles')
<style>
    .im-stock-preview {
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-top: 14px;
        padding: 16px 18px;
        border-radius: 14px;
        border: 1px solid var(--im-teal-border);
        background: var(--im-teal-light);
    }

    .im-stock-preview.show {
        display: flex;
    }

    .im-stock-calc {
        padding: 16px 18px;
        border-radius: 14px;
        border: 1px solid var(--im-border);
        background: var(--im-surface-alt);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
</style>
@endpush

@section('content')

    <nav class="im-breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('inventory.index') }}">Persediaan</a>
            <span>/</span>
        @endif
        <span>Stok Masuk</span>
    </nav>

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="package-plus" size="16" />
                <span>Inventory &middot; Stock In</span>
            </div>
            <h1 class="im-hero-title">Tambah Stok Produk</h1>
            <p class="im-hero-desc">
                Catat persediaan baru yang masuk ke IntanMitha Collection. Jumlah stok
                otomatis bertambah dan tersimpan di riwayat persediaan.
            </p>
        </div>
        <div class="im-hero-actions">
            <a href="{{ auth()->user()->isAdmin() ? route('inventory.index') : route('dashboard') }}" class="im-btn im-btn-hero-outline">
                <x-icon name="arrow-left" size="18" />
                <span>Kembali</span>
            </a>
        </div>
    </section>

    <section class="im-card" style="max-width: 860px;">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="package-plus" size="20" />
                    <span>Form Stok Masuk</span>
                </h3>
                <p class="im-card-sub">Pilih produk dan masukkan jumlah unit yang ditambahkan</p>
            </div>
        </div>

        <div class="im-card-body">
            @if ($errors->any())
                <div class="im-flash im-flash-error">
                    <span class="im-flash-icon"><x-icon name="alert-circle" size="20" /></span>
                    <div>
                        <strong>Stok belum dapat diproses</strong>
                        <p>Periksa kembali data stok masuk yang dimasukkan.</p>
                    </div>
                </div>
            @endif

            @if ($products->isEmpty())
                <div class="im-empty">
                    <div class="im-empty-icon"><x-icon name="package" size="26" /></div>
                    <h4>Belum Ada Produk Aktif</h4>
                    <p>Stok masuk hanya dapat dicatat untuk produk yang berstatus aktif.</p>
                    <a href="{{ route('products.index') }}" class="im-btn im-btn-primary">Lihat Produk</a>
                </div>
            @else
                <form action="{{ route('inventory.stock-in.store') }}" method="POST">
                    @csrf

                    <div class="im-form-grid">
                        <div class="im-field im-field-full">
                            <label for="product_id" class="im-label">
                                Produk <span class="im-label-req">*</span>
                            </label>
                            <select id="product_id" name="product_id" class="im-select" required>
                                <option value="">Pilih produk</option>
                                @foreach ($products as $product)
                                    <option
                                        value="{{ $product->id }}"
                                        data-name="{{ $product->name }}"
                                        data-code="{{ $product->product_code }}"
                                        data-stock="{{ $product->stock }}"
                                        data-category="{{ $product->category->name }}"
                                        {{ (string) old('product_id') === (string) $product->id ? 'selected' : '' }}
                                    >
                                        {{ $product->product_code }} - {{ $product->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id')
                                <div class="im-error-text">{{ $message }}</div>
                            @enderror

                            <div class="im-stock-preview" id="productPreview">
                                <div>
                                    <div style="font-weight: 800; color: var(--im-text);" id="previewName">-</div>
                                    <div style="font-size: 0.875rem; color: var(--im-text-secondary);" id="previewMeta">-</div>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-size: 0.875rem; color: var(--im-teal-dark); font-weight: 600;">Stok Saat Ini</div>
                                    <div style="font-size: 1.375rem; font-weight: 800; color: var(--im-teal-dark);" class="im-tabular">
                                        <span id="previewStock">0</span> unit
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="im-field">
                            <label for="quantity" class="im-label">
                                Jumlah Stok Masuk <span class="im-label-req">*</span>
                            </label>
                            <input
                                type="number"
                                id="quantity"
                                name="quantity"
                                value="{{ old('quantity') }}"
                                class="im-input im-tabular"
                                min="1"
                                step="1"
                                placeholder="Contoh: 10"
                                required
                            >
                            @error('quantity')
                                <div class="im-error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="im-field">
                            <label class="im-label">Perkiraan Stok Baru</label>
                            <div class="im-stock-calc">
                                <span style="color: var(--im-text-muted); font-weight: 600;">Total setelah ditambah</span>
                                <strong id="newStock" class="im-tabular" style="font-size: 1.25rem; color: var(--im-teal);">-</strong>
                            </div>
                        </div>

                        <div class="im-field im-field-full">
                            <label for="notes" class="im-label">Keterangan</label>
                            <textarea
                                id="notes"
                                name="notes"
                                class="im-textarea"
                                maxlength="1000"
                                placeholder="Contoh: Restock produk dari pemasok."
                            >{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="im-error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="im-form-actions">
                        <a href="{{ auth()->user()->isAdmin() ? route('inventory.index') : route('dashboard') }}" class="im-btn im-btn-secondary">
                            Batal
                        </a>
                        <button type="submit" class="im-btn im-btn-teal">
                            <x-icon name="check" size="18" />
                            <span>Simpan Stok Masuk</span>
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const productSelect = document.getElementById('product_id');
    const quantityInput = document.getElementById('quantity');
    const preview = document.getElementById('productPreview');
    const previewName = document.getElementById('previewName');
    const previewMeta = document.getElementById('previewMeta');
    const previewStock = document.getElementById('previewStock');
    const newStock = document.getElementById('newStock');

    function updatePreview() {
        if (!productSelect) return;
        const opt = productSelect.options[productSelect.selectedIndex];
        if (!opt || !opt.value) {
            if (preview) preview.classList.remove('show');
            if (newStock) newStock.textContent = '-';
            return;
        }

        const currentStock = Number(opt.dataset.stock || 0);
        const qty = Number(quantityInput?.value || 0);

        if (preview) preview.classList.add('show');
        if (previewName) previewName.textContent = opt.dataset.name;
        if (previewMeta) previewMeta.textContent = opt.dataset.code + ' • ' + opt.dataset.category;
        if (previewStock) previewStock.textContent = currentStock.toLocaleString('id-ID');
        if (newStock) {
            newStock.textContent = qty > 0
                ? (currentStock + qty).toLocaleString('id-ID') + ' unit'
                : currentStock.toLocaleString('id-ID') + ' unit';
        }
    }

    if (productSelect) productSelect.addEventListener('change', updatePreview);
    if (quantityInput) quantityInput.addEventListener('input', updatePreview);
    updatePreview();
});
</script>
@endpush
