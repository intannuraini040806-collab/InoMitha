@extends('layouts.app')

@section('title', 'Stok Keluar | InoMitha')
@section('page-title', 'Stok Keluar')
@section('page-subtitle', 'Catat pengurangan stok produk di luar transaksi penjualan')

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
        border: 1px solid var(--im-warning-border);
        background: var(--im-warning-bg);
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

    .im-stock-warning {
        display: none;
        margin-top: 8px;
        color: var(--im-danger);
        font-size: 0.9375rem;
        font-weight: 700;
    }

    .im-stock-warning.show {
        display: block;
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
        <span>Stok Keluar</span>
    </nav>

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="package-minus" size="16" />
                <span>Inventory &middot; Stock Out</span>
            </div>
            <h1 class="im-hero-title">Catat Stok Keluar</h1>
            <p class="im-hero-desc">
                Catat pengurangan persediaan di luar transaksi penjualan, seperti produk
                rusak, hilang, sampel, atau kebutuhan operasional lainnya.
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
                    <x-icon name="package-minus" size="20" />
                    <span>Form Stok Keluar</span>
                </h3>
                <p class="im-card-sub">Pilih produk, jumlah stok keluar, dan alasan pengurangan stok</p>
            </div>
        </div>

        <div class="im-card-body">
            @if ($errors->any())
                <div class="im-flash im-flash-error">
                    <span class="im-flash-icon"><x-icon name="alert-circle" size="20" /></span>
                    <div>
                        <strong>Data belum dapat disimpan</strong>
                        <p>Periksa kembali produk, jumlah, dan alasan stok keluar.</p>
                    </div>
                </div>
            @endif

            @if ($products->isEmpty())
                <div class="im-empty">
                    <div class="im-empty-icon"><x-icon name="package" size="26" /></div>
                    <h4>Tidak Ada Produk yang Dapat Dipilih</h4>
                    <p>Stok keluar hanya dapat dilakukan pada produk aktif yang masih memiliki stok.</p>
                </div>
            @else
                <form action="{{ route('inventory.stock-out.store') }}" method="POST" id="stockOutForm">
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
                                        data-category="{{ $product->category->name }}"
                                        data-stock="{{ $product->stock }}"
                                        data-minimum="{{ $product->minimum_stock }}"
                                        {{ (string) old('product_id') === (string) $product->id ? 'selected' : '' }}
                                    >
                                        {{ $product->product_code }} - {{ $product->name }} ({{ $product->stock }} unit)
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
                                    <div style="font-size: 0.875rem; color: var(--im-warning); font-weight: 600;">Stok Tersedia</div>
                                    <div style="font-size: 1.375rem; font-weight: 800; color: var(--im-warning);" class="im-tabular">
                                        <span id="previewStock">0</span> unit
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="im-field">
                            <label for="quantity" class="im-label">
                                Jumlah Stok Keluar <span class="im-label-req">*</span>
                            </label>
                            <input
                                type="number"
                                id="quantity"
                                name="quantity"
                                value="{{ old('quantity') }}"
                                class="im-input im-tabular"
                                min="1"
                                step="1"
                                placeholder="Contoh: 2"
                                required
                            >
                            <div class="im-stock-warning" id="stockWarning">
                                Jumlah stok keluar melebihi stok yang tersedia.
                            </div>
                            @error('quantity')
                                <div class="im-error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="im-field">
                            <label class="im-label">Perkiraan Sisa Stok</label>
                            <div class="im-stock-calc">
                                <span style="color: var(--im-text-muted); font-weight: 600;">Sisa setelah dikurangi</span>
                                <strong id="remainingStock" class="im-tabular" style="font-size: 1.25rem; color: var(--im-primary);">-</strong>
                            </div>
                        </div>

                        <div class="im-field im-field-full">
                            <label for="notes" class="im-label">
                                Alasan / Keterangan <span class="im-label-req">*</span>
                            </label>
                            <textarea
                                id="notes"
                                name="notes"
                                class="im-textarea"
                                maxlength="1000"
                                placeholder="Contoh: 2 produk rusak saat pemeriksaan persediaan."
                                required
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
                        <button type="submit" class="im-btn im-btn-primary" id="submitButton">
                            <x-icon name="check" size="18" />
                            <span>Simpan Stok Keluar</span>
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
    const remainingStock = document.getElementById('remainingStock');
    const stockWarning = document.getElementById('stockWarning');
    const submitButton = document.getElementById('submitButton');

    function updatePreview() {
        if (!productSelect) return;
        const opt = productSelect.options[productSelect.selectedIndex];
        if (!opt || !opt.value) {
            if (preview) preview.classList.remove('show');
            if (remainingStock) remainingStock.textContent = '-';
            if (stockWarning) stockWarning.classList.remove('show');
            if (submitButton) submitButton.disabled = false;
            return;
        }

        const currentStock = Number(opt.dataset.stock || 0);
        const qty = Number(quantityInput?.value || 0);
        const isExceed = qty > currentStock;

        if (preview) preview.classList.add('show');
        if (previewName) previewName.textContent = opt.dataset.name;
        if (previewMeta) previewMeta.textContent = opt.dataset.code + ' • ' + opt.dataset.category;
        if (previewStock) previewStock.textContent = currentStock.toLocaleString('id-ID');

        if (remainingStock) {
            remainingStock.textContent = qty > 0
                ? Math.max(0, currentStock - qty).toLocaleString('id-ID') + ' unit'
                : currentStock.toLocaleString('id-ID') + ' unit';
        }
        if (stockWarning) stockWarning.classList.toggle('show', isExceed);
        if (submitButton) submitButton.disabled = isExceed;
    }

    if (productSelect) productSelect.addEventListener('change', updatePreview);
    if (quantityInput) quantityInput.addEventListener('input', updatePreview);
    updatePreview();
});
</script>
@endpush
