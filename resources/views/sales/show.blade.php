@extends('layouts.app')

@section('title', 'Detail Transaksi | InoMitha')
@section('page-title', 'Detail Transaksi')
@section('page-subtitle', 'Rincian produk, pelanggan, dan pembayaran transaksi')

@push('styles')
<style>
    .im-sale-detail-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 24px;
        align-items: start;
    }

    .im-summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid var(--im-border);
        font-size: 1rem;
    }

    .im-summary-row:last-child {
        border-bottom: none;
    }

    .im-grand-total {
        margin-top: 16px;
        padding: 18px 20px;
        border-radius: 15px;
        background: linear-gradient(135deg, var(--im-primary-dark), var(--im-primary));
        color: #ffffff;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .im-grand-total strong {
        font-size: 1.5rem;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    .hidden {
        display: none !important;
    }

    .im-toast {
        position: fixed;
        right: 24px;
        bottom: 24px;
        z-index: 10000;
        padding: 14px 20px;
        border-radius: 12px;
        color: #ffffff;
        background: var(--im-teal);
        font-size: 1rem;
        font-weight: 700;
        box-shadow: var(--im-shadow-lg);
        opacity: 0;
        transform: translateY(10px);
        transition: 0.25s ease;
    }

    .im-toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    .im-toast.error {
        background: var(--im-danger);
    }

    @media (max-width: 980px) {
        .im-sale-detail-grid {
            grid-template-columns: 1fr;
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
        <span>{{ $sale->invoice_number }}</span>
    </nav>

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="receipt" size="16" />
                <span>Sales Transaction</span>
            </div>
            <h1 class="im-hero-title">{{ $sale->invoice_number }}</h1>
            <p class="im-hero-desc">
                Detail transaksi penjualan IntanMitha Collection beserta produk, pelanggan,
                kasir, dan rincian pembayaran.
            </p>
        </div>

        <div class="im-hero-summary">
            <span class="im-hero-summary-label">Status Transaksi</span>
            <div style="margin-top: 6px;">
                <span
                    id="heroStatusBadge"
                    class="im-badge {{ $sale->status === 'completed' ? 'im-badge-success' : 'im-badge-danger' }}"
                    style="font-size: 1rem; padding: 8px 16px;"
                >
                    <span id="heroStatusText">{{ $sale->status === 'completed' ? 'Selesai' : 'Dibatalkan' }}</span>
                </span>
            </div>
        </div>
    </section>

    <div id="cancelledNotice" class="im-flash im-flash-error {{ $sale->status === 'cancelled' ? '' : 'hidden' }}">
        <span class="im-flash-icon"><x-icon name="alert-triangle" size="20" /></span>
        <div>
            <strong>Transaksi ini telah dibatalkan</strong>
            <p>
                Transaksi tetap disimpan sebagai riwayat, tetapi tidak dihitung sebagai penjualan
                berhasil dan stok produk telah dikembalikan ke persediaan.
            </p>
        </div>
    </div>

    <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 22px; flex-wrap: wrap;">
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('sales.index') }}" class="im-btn im-btn-secondary">
                <x-icon name="arrow-left" size="18" />
                <span>Kembali</span>
            </a>
            <a href="{{ route('sales.create') }}" class="im-btn im-btn-primary">
                <x-icon name="plus" size="18" />
                <span>Transaksi Baru</span>
            </a>
        </div>

        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button type="button" class="im-btn im-btn-secondary" onclick="window.print()">
                <x-icon name="printer" size="18" />
                <span>Cetak Transaksi</span>
            </button>

            @if (auth()->user()->isAdmin() && $sale->status === 'completed')
                <button type="button" class="im-btn im-btn-danger" id="openCancelModal">
                    <x-icon name="x" size="18" />
                    <span>Batalkan Transaksi</span>
                </button>
            @endif
        </div>
    </div>

    <section class="im-stats-grid">
        <article class="im-stat-card">
            <div class="im-stat-top">
                <span class="im-stat-label">Tanggal Transaksi</span>
                <div class="im-stat-icon"><x-icon name="calendar" size="22" /></div>
            </div>
            <div class="im-stat-value" style="font-size: 1.35rem;">{{ $sale->sale_date->format('d M Y') }}</div>
            <div class="im-stat-note im-tabular">{{ $sale->sale_date->format('H:i') }} WIB</div>
        </article>

        <article class="im-stat-card is-gold">
            <div class="im-stat-top">
                <span class="im-stat-label">Pelanggan</span>
                <div class="im-stat-icon"><x-icon name="user" size="22" /></div>
            </div>
            <div class="im-stat-value" style="font-size: 1.35rem;">{{ $sale->customer?->name ?? 'Pelanggan Umum' }}</div>
            <div class="im-stat-note">{{ $sale->customer?->customer_code ?? 'Non-Member' }}</div>
        </article>

        <article class="im-stat-card is-teal">
            <div class="im-stat-top">
                <span class="im-stat-label">Kasir / Petugas</span>
                <div class="im-stat-icon"><x-icon name="shield-check" size="22" /></div>
            </div>
            <div class="im-stat-value" style="font-size: 1.35rem;">{{ $sale->user?->name ?? '-' }}</div>
            <div class="im-stat-note">Pencatat transaksi</div>
        </article>

        <article class="im-stat-card is-navy">
            <div class="im-stat-top">
                <span class="im-stat-label">Jumlah Produk</span>
                <div class="im-stat-icon"><x-icon name="package" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ $sale->items->count() }} Produk</div>
            <div class="im-stat-note im-tabular">{{ $sale->items->sum('quantity') }} total item</div>
        </article>
    </section>

    <div class="im-sale-detail-grid">
        <section class="im-card" style="margin-bottom: 0;">
            <div class="im-card-header">
                <div>
                    <h3 class="im-card-title">
                        <x-icon name="package" size="20" />
                        <span>Detail Produk</span>
                    </h3>
                    <p class="im-card-sub">Daftar produk yang tercatat dalam transaksi ini</p>
                </div>
                <span class="im-badge im-badge-primary im-tabular">{{ $sale->items->count() }} Produk</span>
            </div>

            <div class="im-table-wrap">
                <table class="im-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga Satuan</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sale->items as $item)
                            <tr>
                                <td>
                                    <div style="font-weight: 700;">{{ $item->product?->name ?? 'Produk Tidak Tersedia' }}</div>
                                    <div style="font-size: 0.875rem; color: var(--im-text-muted);" class="im-tabular">
                                        {{ $item->product?->product_code ?? '-' }}
                                    </div>
                                </td>
                                <td>
                                    <span class="im-badge im-badge-primary">{{ $item->product?->category?->name ?? '-' }}</span>
                                </td>
                                <td class="im-tabular">Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}</td>
                                <td class="im-tabular">
                                    <span class="im-badge im-badge-neutral">{{ $item->quantity }}</span>
                                </td>
                                <td class="im-tabular">
                                    <strong>Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</strong>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="im-empty">
                                        <h4>Tidak ada detail produk</h4>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        @php
            $paymentMethod = $sale->payment_method ?? 'cash';
            $paidAmount = (float) ($sale->paid_amount ?? 0);
            $changeAmount = (float) ($sale->change_amount ?? 0);
        @endphp

        <aside class="im-card" style="margin-bottom: 0;">
            <div class="im-card-header">
                <div>
                    <h3 class="im-card-title">
                        <x-icon name="credit-card" size="20" />
                        <span>Ringkasan Pembayaran</span>
                    </h3>
                    <p class="im-card-sub">Rincian nilai transaksi</p>
                </div>
            </div>

            <div class="im-card-body">
                <div class="im-summary-row">
                    <span>Jenis Produk</span>
                    <strong class="im-tabular">{{ $sale->items->count() }}</strong>
                </div>
                <div class="im-summary-row">
                    <span>Total Item</span>
                    <strong class="im-tabular">{{ $sale->items->sum('quantity') }}</strong>
                </div>
                <div class="im-summary-row">
                    <span>Status</span>
                    <strong id="summaryStatusText">{{ $sale->status === 'completed' ? 'Selesai' : 'Dibatalkan' }}</strong>
                </div>
                <div class="im-summary-row">
                    <span>Metode Pembayaran</span>
                    <span class="im-badge {{ $paymentMethod === 'qris' ? 'im-badge-info' : 'im-badge-teal' }}">
                        {{ $paymentMethod === 'qris' ? 'QRIS' : 'CASH' }}
                    </span>
                </div>
                <div class="im-summary-row">
                    <span>Uang Diterima</span>
                    <strong class="im-tabular">Rp {{ number_format($paidAmount, 0, ',', '.') }}</strong>
                </div>
                @if ($paymentMethod === 'cash')
                    <div class="im-summary-row">
                        <span>Kembalian</span>
                        <strong class="im-tabular">Rp {{ number_format($changeAmount, 0, ',', '.') }}</strong>
                    </div>
                @endif

                <div class="im-grand-total">
                    <span>Total Pembayaran</span>
                    <strong>Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</strong>
                </div>

                <p class="im-help-text" id="summaryNote" style="margin-top: 14px;">
                    @if ($sale->status === 'completed')
                        Total pembayaran dihitung berdasarkan harga produk saat transaksi dilakukan.
                    @else
                        Transaksi dibatalkan dan tidak dihitung sebagai penjualan berhasil.
                    @endif
                </p>
            </div>
        </aside>
    </div>

    @if (auth()->user()->isAdmin() && $sale->status === 'completed')
        <div class="im-modal-overlay" id="cancelModal" aria-hidden="true">
            <div class="im-modal" role="dialog" aria-modal="true" aria-labelledby="cancelModalTitle">
                <div class="im-modal-icon" style="background: linear-gradient(135deg, var(--im-danger), #e11d48);">
                    <x-icon name="alert-triangle" size="26" />
                </div>
                <h3 class="im-modal-title" id="cancelModalTitle">Batalkan Transaksi?</h3>
                <p class="im-modal-desc">
                    Tindakan ini akan mengubah status invoice <strong>{{ $sale->invoice_number }}</strong>
                    menjadi dibatalkan dan mengembalikan seluruh stok produk ke persediaan.
                </p>
                <form action="{{ route('sales.cancel', $sale) }}" method="POST" id="cancelSaleForm">
                    @csrf
                    @method('PATCH')
                    <div class="im-modal-actions">
                        <button type="button" class="im-btn im-btn-secondary" id="closeCancelModal">Batal</button>
                        <button type="submit" class="im-btn im-btn-danger" id="confirmCancelButton" style="background: var(--im-danger); color: #fff;">
                            Ya, Batalkan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

@endsection

@push('scripts')
@if (auth()->user()->isAdmin() && $sale->status === 'completed')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const cancelModal = document.getElementById('cancelModal');
    const openCancelModalButton = document.getElementById('openCancelModal');
    const closeCancelModalButton = document.getElementById('closeCancelModal');
    const cancelSaleForm = document.getElementById('cancelSaleForm');
    const confirmCancelButton = document.getElementById('confirmCancelButton');
    const heroStatusBadge = document.getElementById('heroStatusBadge');
    const heroStatusText = document.getElementById('heroStatusText');
    const summaryStatusText = document.getElementById('summaryStatusText');
    const summaryNote = document.getElementById('summaryNote');
    const cancelledNotice = document.getElementById('cancelledNotice');

    function openCancelModal() {
        if (!cancelModal) return;
        cancelModal.classList.add('show');
        cancelModal.setAttribute('aria-hidden', 'false');
    }

    function closeCancelModal() {
        if (!cancelModal) return;
        cancelModal.classList.remove('show');
        cancelModal.setAttribute('aria-hidden', 'true');
    }

    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = 'im-toast ' + (type === 'error' ? 'error' : '');
        toast.textContent = message;
        document.body.appendChild(toast);
        requestAnimationFrame(() => toast.classList.add('show'));
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 250);
        }, 4000);
    }

    if (openCancelModalButton) openCancelModalButton.addEventListener('click', openCancelModal);
    if (closeCancelModalButton) closeCancelModalButton.addEventListener('click', closeCancelModal);
    if (cancelModal) {
        cancelModal.addEventListener('click', function (e) {
            if (e.target === cancelModal) closeCancelModal();
        });
    }

    if (cancelSaleForm) {
        cancelSaleForm.addEventListener('submit', async function (event) {
            event.preventDefault();
            confirmCancelButton.disabled = true;
            closeCancelModalButton.disabled = true;
            confirmCancelButton.textContent = 'Membatalkan...';

            try {
                const response = await fetch(cancelSaleForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new FormData(cancelSaleForm),
                });
                const data = await response.json();
                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Transaksi gagal dibatalkan.');
                }

                closeCancelModal();
                heroStatusBadge.classList.remove('im-badge-success');
                heroStatusBadge.classList.add('im-badge-danger');
                heroStatusText.textContent = data.status_label || 'Dibatalkan';
                summaryStatusText.textContent = 'Dibatalkan';
                summaryNote.textContent = 'Transaksi dibatalkan dan tidak dihitung sebagai penjualan berhasil.';
                cancelledNotice.classList.remove('hidden');
                if (openCancelModalButton) openCancelModalButton.remove();
                if (cancelModal) cancelModal.remove();

                showToast(data.message || 'Transaksi berhasil dibatalkan dan stok dikembalikan.', 'success');
            } catch (error) {
                confirmCancelButton.disabled = false;
                closeCancelModalButton.disabled = false;
                confirmCancelButton.textContent = 'Ya, Batalkan Transaksi';
                showToast(error.message || 'Terjadi kesalahan saat membatalkan transaksi.', 'error');
            }
        });
    }
});
</script>
@endif
@endpush
