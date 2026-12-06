@extends('layouts.app')

@section('title', 'Transaksi Baru | InoMitha')
@section('page-title', 'Transaksi Penjualan Baru')
@section('page-subtitle', 'Catat transaksi penjualan dan perbarui stok otomatis')

@push('styles')
<style>
    .im-sale-layout {
        display: grid;
        grid-template-columns: 1.55fr 1fr;
        gap: 24px;
        align-items: start;
    }

    .im-summary-sticky {
        position: sticky;
        top: 102px;
    }

    .im-summary-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 18px;
    }

    .im-summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        font-size: 1rem;
        color: var(--im-text-secondary);
    }

    .im-summary-row strong {
        color: var(--im-text);
        font-variant-numeric: tabular-nums;
    }

    .im-grand-total-box {
        padding: 18px 20px;
        border-radius: 16px;
        background: linear-gradient(135deg, var(--im-primary-dark), var(--im-primary));
        color: #ffffff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .im-grand-total-box span {
        font-size: 1rem;
        font-weight: 600;
        color: #f4dce7;
    }

    .im-grand-total-box strong {
        font-size: 1.625rem;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    .im-row-warning {
        display: none;
        margin-top: 6px;
        color: var(--im-danger);
        font-size: 0.875rem;
        font-weight: 700;
    }

    .im-row-warning.show {
        display: block;
    }

    .im-product-meta {
        display: block;
        margin-top: 4px;
        font-size: 0.875rem;
        color: var(--im-text-muted);
    }

    .payment-hidden {
        display: none !important;
    }

    .im-change-box {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 18px;
        border-radius: 12px;
        background: var(--im-teal-light);
        border: 1px solid var(--im-teal-border);
        color: var(--im-teal-dark);
        font-size: 1rem;
        margin-top: 14px;
    }

    .im-change-box strong {
        font-size: 1.25rem;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    .im-qris-box {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px;
        border-radius: 12px;
        background: var(--im-info-bg);
        border: 1px solid var(--im-info-border);
        color: var(--im-info);
        margin-top: 14px;
        font-size: 0.9375rem;
        font-weight: 600;
    }

    .im-qris-box input[type="checkbox"] {
        width: 20px;
        height: 20px;
        margin-top: 2px;
        accent-color: var(--im-primary);
        flex-shrink: 0;
    }

    .stock-text.danger { color: var(--im-danger); font-weight: 700; }
    .stock-text.warning { color: var(--im-warning); font-weight: 700; }

    @media (max-width: 1080px) {
        .im-sale-layout {
            grid-template-columns: 1fr;
        }

        .im-summary-sticky {
            position: static;
        }
    }
</style>
@endpush

@section('content')

    <nav class="im-breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('sales.index') }}">Transaksi Penjualan</a>
        <span>/</span>
        <span>Transaksi Baru</span>
    </nav>

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="shopping-bag" size="16" />
                <span>Point of Sale</span>
            </div>
            <h1 class="im-hero-title">Buat Transaksi Baru</h1>
            <p class="im-hero-desc">
                Pilih pelanggan dan produk yang dibeli. Sistem otomatis menghitung diskon
                member, poin, kembalian, dan memperbarui stok produk.
            </p>
        </div>

        <div class="im-hero-summary">
            <span class="im-hero-summary-label">Nomor Invoice</span>
            <span class="im-hero-summary-value" style="font-size: 1.35rem;">{{ $invoicePreview }}</span>
            <span class="im-hero-summary-note">Otomatis dibuat saat disimpan</span>
        </div>
    </section>

    @if ($errors->any())
        <div class="im-flash im-flash-error">
            <span class="im-flash-icon"><x-icon name="alert-circle" size="20" /></span>
            <div>
                <strong>Transaksi belum dapat disimpan</strong>
                <ul style="margin: 6px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('sales.store') }}" method="POST" id="saleForm">
        @csrf

        <div class="im-sale-layout">
            <div>
                {{-- 01. INFORMASI TRANSAKSI --}}
                <section class="im-card">
                    <div class="im-card-header">
                        <div>
                            <h3 class="im-card-title">
                                <x-icon name="user" size="20" />
                                <span>1. Informasi Transaksi</span>
                            </h3>
                            <p class="im-card-sub">Tentukan pelanggan dan waktu transaksi</p>
                        </div>
                    </div>
                    <div class="im-card-body">
                        <div class="im-form-grid">
                            <div class="im-field">
                                <label for="customer_id" class="im-label">Pelanggan</label>
                                <select name="customer_id" id="customer_id" class="im-select">
                                    <option value="">Pelanggan Umum / Non-Member</option>
                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->customer_code }} - {{ $customer->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="im-help-text">Pelanggan Member otomatis mendapatkan diskon 5%.</span>
                            </div>

                            <div class="im-field">
                                <label for="sale_date" class="im-label">
                                    Tanggal &amp; Waktu <span class="im-label-req">*</span>
                                </label>
                                <input
                                    type="datetime-local"
                                    name="sale_date"
                                    id="sale_date"
                                    class="im-input im-tabular"
                                    value="{{ old('sale_date', now()->format('Y-m-d\TH:i')) }}"
                                    required
                                >
                            </div>
                        </div>
                    </div>
                </section>

                {{-- 02. PRODUK YANG DIBELI --}}
                <section class="im-card">
                    <div class="im-card-header">
                        <div>
                            <h3 class="im-card-title">
                                <x-icon name="package" size="20" />
                                <span>2. Produk yang Dibeli</span>
                            </h3>
                            <p class="im-card-sub">Tambahkan satu atau beberapa produk ke keranjang</p>
                        </div>
                        @if ($products->count() > 0)
                            <button type="button" class="im-btn im-btn-primary im-btn-sm" id="addProductButton">
                                <x-icon name="plus" size="17" />
                                <span>Tambah Produk</span>
                            </button>
                        @endif
                    </div>

                    @if ($products->count() > 0)
                        <div class="im-table-wrap">
                            <table class="im-table">
                                <thead>
                                    <tr>
                                        <th style="min-width: 240px;">Produk</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th style="width: 110px;">Jumlah</th>
                                        <th>Subtotal</th>
                                        <th style="width: 60px;"></th>
                                    </tr>
                                </thead>
                                <tbody id="productRows"></tbody>
                            </table>
                        </div>
                    @else
                        <div class="im-empty">
                            <div class="im-empty-icon"><x-icon name="package" size="26" /></div>
                            <h4>Tidak Ada Produk yang Dapat Dijual</h4>
                            <p>Belum ada produk aktif dengan stok tersedia. Tambahkan stok melalui menu Persediaan.</p>
                        </div>
                    @endif
                </section>

                {{-- 03. INFORMASI PEMBAYARAN --}}
                <section class="im-card">
                    <div class="im-card-header">
                        <div>
                            <h3 class="im-card-title">
                                <x-icon name="credit-card" size="20" />
                                <span>3. Informasi Pembayaran</span>
                            </h3>
                            <p class="im-card-sub">Pilih metode pembayaran yang diterima dari pelanggan</p>
                        </div>
                    </div>
                    <div class="im-card-body">
                        <div class="im-field" style="margin-bottom: 18px;">
                            <label for="payment_method" class="im-label">Metode Pembayaran</label>
                            <select name="payment_method" id="payment_method" class="im-select" required>
                                <option value="cash" {{ old('payment_method', 'cash') === 'cash' ? 'selected' : '' }}>
                                    Tunai / Cash
                                </option>
                                <option value="qris" {{ old('payment_method') === 'qris' ? 'selected' : '' }}>
                                    QRIS
                                </option>
                            </select>
                        </div>

                        <div class="im-field" id="cashPaymentField">
                            <label for="paid_amount" class="im-label">Uang Diterima (Rp)</label>
                            <input
                                type="number"
                                name="paid_amount"
                                id="paid_amount"
                                class="im-input im-tabular"
                                min="0"
                                step="1"
                                value="{{ old('paid_amount', '') }}"
                                placeholder="Masukkan jumlah uang tunai"
                            >
                        </div>

                        <div class="im-change-box payment-hidden" id="changePreview">
                            <span>Estimasi Kembalian</span>
                            <strong id="changeAmount">Rp0</strong>
                        </div>

                        <div class="payment-hidden" id="qrisPaymentField">
                            <label class="im-qris-box" for="qris_confirmed">
                                <input
                                    type="checkbox"
                                    name="qris_confirmed"
                                    id="qris_confirmed"
                                    value="1"
                                    {{ old('qris_confirmed') ? 'checked' : '' }}
                                >
                                <span>Saya sudah memastikan pembayaran QRIS pelanggan berhasil diterima.</span>
                            </label>
                        </div>
                    </div>
                </section>
            </div>

            {{-- RINGKASAN --}}
            <aside class="im-summary-sticky">
                <div class="im-card">
                    <div class="im-card-header">
                        <div>
                            <h3 class="im-card-title">
                                <x-icon name="receipt" size="20" />
                                <span>Ringkasan Transaksi</span>
                            </h3>
                            <p class="im-card-sub">Perhitungan otomatis</p>
                        </div>
                    </div>

                    <div class="im-card-body">
                        <div class="im-summary-list">
                            <div class="im-summary-row">
                                <span>Jenis Produk</span>
                                <strong id="summaryProductCount">0</strong>
                            </div>
                            <div class="im-summary-row">
                                <span>Total Item</span>
                                <strong id="summaryItemCount">0</strong>
                            </div>
                            <div class="im-summary-row">
                                <span>Status Pelanggan</span>
                                <strong id="summaryMembership">Non-Member</strong>
                            </div>
                            <div class="im-summary-row">
                                <span>Subtotal</span>
                                <strong id="summarySubtotal">Rp0</strong>
                            </div>
                            <div class="im-summary-row">
                                <span>Diskon Member (5%)</span>
                                <strong id="summaryDiscount" style="color: var(--im-teal);">Rp0</strong>
                            </div>
                            <div class="im-summary-row">
                                <span>Estimasi Poin</span>
                                <strong id="summaryPoints">0 poin</strong>
                            </div>
                        </div>

                        <div class="im-grand-total-box">
                            <span>Total Bayar</span>
                            <strong id="grandTotal" data-total="0">Rp0</strong>
                        </div>

                        <p class="im-help-text" style="margin-bottom: 20px;">
                            Setelah disimpan, stok produk akan berkurang otomatis dan tercatat di Riwayat Persediaan.
                        </p>

                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <button
                                type="submit"
                                class="im-btn im-btn-primary"
                                id="submitButton"
                                style="width: 100%; min-height: 50px;"
                                {{ $products->count() === 0 ? 'disabled' : '' }}
                            >
                                <x-icon name="check" size="18" />
                                <span>Simpan Transaksi</span>
                            </button>

                            <a href="{{ route('sales.index') }}" class="im-btn im-btn-secondary" style="width: 100%;">
                                Batal
                            </a>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </form>

@endsection

@push('scripts')
@if ($products->count() > 0)
@php
    $productsForJs = $products->map(function ($product) {
        return [
            'id' => $product->id,
            'code' => $product->product_code,
            'name' => $product->name,
            'category' => $product->category ? $product->category->name : 'Tanpa Kategori',
            'price' => (float) $product->price,
            'stock' => (int) $product->stock,
            'minimum_stock' => (int) $product->minimum_stock,
        ];
    })->values();

    $customersForJs = $customers->map(function ($customer) {
        return [
            'id' => $customer->id,
            'name' => $customer->name,
            'membership_status' => $customer->membership_status,
        ];
    })->values();

    $oldProductsForJs = old('products', []);
@endphp

<script>
    const products = @json($productsForJs);
    const customers = @json($customersForJs);
    const oldProducts = @json($oldProductsForJs);

    const productRows = document.getElementById('productRows');
    const addProductButton = document.getElementById('addProductButton');
    const grandTotalElement = document.getElementById('grandTotal');
    const summaryProductCount = document.getElementById('summaryProductCount');
    const summaryItemCount = document.getElementById('summaryItemCount');
    const summaryMembership = document.getElementById('summaryMembership');
    const summarySubtotal = document.getElementById('summarySubtotal');
    const summaryDiscount = document.getElementById('summaryDiscount');
    const summaryPoints = document.getElementById('summaryPoints');
    const customerSelect = document.getElementById('customer_id');
    const submitButton = document.getElementById('submitButton');
    const saleForm = document.getElementById('saleForm');
    let rowIndex = 0;

    function formatRupiah(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(value);
    }

    function escapeHtml(value) {
        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function buildProductOptions(selectedId = '') {
        let options = '<option value="">Pilih produk...</option>';
        products.forEach(function (product) {
            const selected = String(product.id) === String(selectedId) ? 'selected' : '';
            options += `<option value="${product.id}" ${selected}>${escapeHtml(product.code)} - ${escapeHtml(product.name)}</option>`;
        });
        return options;
    }

    function findProduct(productId) {
        return products.find(function (p) { return String(p.id) === String(productId); });
    }

    function findCustomer(customerId) {
        return customers.find(function (c) { return String(c.id) === String(customerId); });
    }

    function addProductRow(selectedProductId = '', quantity = 1) {
        const currentIndex = rowIndex++;
        const row = document.createElement('tr');
        row.classList.add('product-row');

        row.innerHTML = `
            <td>
                <select name="products[${currentIndex}][product_id]" class="im-select product-select" required>
                    ${buildProductOptions(selectedProductId)}
                </select>
                <span class="im-product-meta product-meta">Pilih produk yang dibeli</span>
                <span class="im-row-warning row-warning">Total jumlah produk melebihi stok tersedia.</span>
            </td>
            <td class="im-tabular"><strong class="price-text">Rp0</strong></td>
            <td class="im-tabular"><span class="stock-text">-</span></td>
            <td>
                <input type="number" name="products[${currentIndex}][quantity]" class="im-input im-tabular qty-input" value="${quantity}" min="1" step="1" required>
            </td>
            <td class="im-tabular"><strong class="subtotal-text">Rp0</strong></td>
            <td>
                <button type="button" class="im-btn im-btn-danger im-btn-sm btn-remove" title="Hapus baris" style="min-height: 40px; padding: 8px 10px;">
                    &times;
                </button>
            </td>
        `;

        productRows.appendChild(row);

        const select = row.querySelector('.product-select');
        const quantityInput = row.querySelector('.qty-input');
        const removeButton = row.querySelector('.btn-remove');

        select.addEventListener('change', function () { updateRow(row); });
        quantityInput.addEventListener('input', function () {
            if (quantityInput.value !== '' && Number(quantityInput.value) < 1) {
                quantityInput.value = 1;
            }
            updateRow(row);
        });
        removeButton.addEventListener('click', function () {
            row.remove();
            if (productRows.querySelectorAll('.product-row').length === 0) {
                addProductRow();
            }
            updateSummary();
        });

        updateRow(row);
    }

    function updateRow(row) {
        const select = row.querySelector('.product-select');
        const quantityInput = row.querySelector('.qty-input');
        const priceElement = row.querySelector('.price-text');
        const stockElement = row.querySelector('.stock-text');
        const subtotalElement = row.querySelector('.subtotal-text');
        const metaElement = row.querySelector('.product-meta');
        const product = findProduct(select.value);

        if (!product) {
            priceElement.textContent = 'Rp0';
            stockElement.textContent = '-';
            stockElement.className = 'stock-text';
            subtotalElement.textContent = 'Rp0';
            metaElement.textContent = 'Pilih produk yang dibeli';
            updateSummary();
            return;
        }

        let quantity = Number(quantityInput.value);
        if (!Number.isInteger(quantity) || quantity < 1) quantity = 1;

        priceElement.textContent = formatRupiah(product.price);
        stockElement.textContent = product.stock + ' unit';
        stockElement.className = 'stock-text';
        if (product.stock === 0) stockElement.classList.add('danger');
        else if (product.stock <= product.minimum_stock) stockElement.classList.add('warning');

        subtotalElement.textContent = formatRupiah(product.price * quantity);
        metaElement.textContent = product.category;
        updateSummary();
    }

    function updateSummary() {
        const rows = productRows.querySelectorAll('.product-row');
        let totalItem = 0;
        let subtotalCents = 0;
        let hasInvalidStock = false;
        const selectedProducts = new Set();
        const productQuantities = {};

        rows.forEach(function (row) {
            const select = row.querySelector('.product-select');
            const quantityInput = row.querySelector('.qty-input');
            const product = findProduct(select.value);
            if (!product) return;

            let quantity = Number(quantityInput.value);
            if (!Number.isInteger(quantity) || quantity < 1) quantity = 1;

            selectedProducts.add(String(product.id));
            totalItem += quantity;
            subtotalCents += Math.round(product.price * 100) * quantity;
            productQuantities[product.id] = (productQuantities[product.id] || 0) + quantity;
        });

        Object.keys(productQuantities).forEach(function (productId) {
            const product = findProduct(productId);
            if (product && productQuantities[productId] > product.stock) hasInvalidStock = true;
        });

        rows.forEach(function (row) {
            const select = row.querySelector('.product-select');
            const warningElement = row.querySelector('.row-warning');
            const product = findProduct(select.value);
            if (!product) {
                warningElement.classList.remove('show');
                return;
            }
            const totalQty = productQuantities[product.id] || 0;
            warningElement.classList.toggle('show', totalQty > product.stock);
        });

        const selectedCustomer = findCustomer(customerSelect.value);
        const isMember = selectedCustomer && selectedCustomer.membership_status === 'member';
        const discountCents = isMember ? Math.round(subtotalCents * 0.05) : 0;
        const totalCents = subtotalCents - discountCents;
        const totalAmount = totalCents / 100;
        const pointsEarned = isMember ? Math.floor(totalCents / 1000000) : 0;

        summaryProductCount.textContent = selectedProducts.size;
        summaryItemCount.textContent = totalItem;
        summaryMembership.textContent = isMember ? 'Member' : 'Non-Member';
        summarySubtotal.textContent = formatRupiah(subtotalCents / 100);
        summaryDiscount.textContent = formatRupiah(discountCents / 100);
        summaryPoints.textContent = pointsEarned + ' poin';
        grandTotalElement.textContent = formatRupiah(totalAmount);

        updatePaymentSummary(totalAmount);
        submitButton.disabled = selectedProducts.size === 0 || hasInvalidStock;
    }

    const paymentMethod = document.getElementById('payment_method');
    const paidAmountInput = document.getElementById('paid_amount');
    const cashPaymentField = document.getElementById('cashPaymentField');
    const qrisPaymentField = document.getElementById('qrisPaymentField');
    const qrisConfirmed = document.getElementById('qris_confirmed');
    const changePreview = document.getElementById('changePreview');
    const changeAmount = document.getElementById('changeAmount');

    function updatePaymentMethod() {
        const isCash = paymentMethod.value === 'cash';
        cashPaymentField.classList.toggle('payment-hidden', !isCash);
        qrisPaymentField.classList.toggle('payment-hidden', isCash);
        changePreview.classList.toggle('payment-hidden', !isCash);
        paidAmountInput.required = isCash;
        qrisConfirmed.required = !isCash;
        updatePaymentSummary(Number(grandTotalElement.dataset.total || 0));
    }

    function updatePaymentSummary(total) {
        grandTotalElement.dataset.total = total;
        if (paymentMethod.value === 'cash') {
            const paid = Number(paidAmountInput.value || 0);
            changeAmount.textContent = formatRupiah(Math.max(0, paid - total));
        } else {
            changeAmount.textContent = formatRupiah(0);
        }
    }

    paymentMethod.addEventListener('change', updatePaymentMethod);
    customerSelect.addEventListener('change', updateSummary);
    paidAmountInput.addEventListener('input', function () {
        updatePaymentSummary(Number(grandTotalElement.dataset.total || 0));
    });

    if (addProductButton) {
        addProductButton.addEventListener('click', function () { addProductRow(); });
    }

    if (Array.isArray(oldProducts) && oldProducts.length > 0) {
        oldProducts.forEach(function (item) {
            addProductRow(item.product_id ?? '', item.quantity ?? 1);
        });
    } else {
        addProductRow();
    }

    updatePaymentMethod();

    saleForm.addEventListener('submit', function (event) {
        const rows = productRows.querySelectorAll('.product-row');
        let selectedCount = 0;
        let invalidQuantity = false;
        const productQuantities = {};

        rows.forEach(function (row) {
            const select = row.querySelector('.product-select');
            const quantityInput = row.querySelector('.qty-input');
            const product = findProduct(select.value);
            if (!product) return;
            selectedCount++;
            const qty = Number(quantityInput.value);
            if (!Number.isInteger(qty) || qty < 1) { invalidQuantity = true; return; }
            productQuantities[product.id] = (productQuantities[product.id] || 0) + qty;
        });

        if (selectedCount === 0) {
            event.preventDefault();
            alert('Pilih minimal satu produk sebelum menyimpan transaksi.');
            return;
        }
        if (invalidQuantity) {
            event.preventDefault();
            alert('Jumlah produk harus berupa bilangan bulat minimal 1.');
            return;
        }
        let invalidStock = false;
        Object.keys(productQuantities).forEach(function (id) {
            const product = findProduct(id);
            if (product && productQuantities[id] > product.stock) invalidStock = true;
        });
        if (invalidStock) {
            event.preventDefault();
            alert('Total jumlah produk yang sama melebihi stok tersedia.');
            return;
        }
        if (paymentMethod.value === 'cash') {
            const total = Number(grandTotalElement.dataset.total || 0);
            const paid = Number(paidAmountInput.value || 0);
            if (paid < total) {
                event.preventDefault();
                alert('Uang yang diterima belum mencukupi total pembayaran.');
                paidAmountInput.focus();
                return;
            }
        }
        if (paymentMethod.value === 'qris' && !qrisConfirmed.checked) {
            event.preventDefault();
            alert('Pastikan pembayaran QRIS sudah diterima sebelum menyimpan transaksi.');
            return;
        }

        submitButton.disabled = true;
        submitButton.textContent = 'Menyimpan Transaksi...';
    });
</script>
@endif
@endpush
