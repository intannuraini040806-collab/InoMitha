@extends('layouts.app')

@section('title', 'Detail Pelanggan | InoMitha')
@section('page-title', 'Detail Pelanggan')
@section('page-subtitle', 'Informasi lengkap dan riwayat transaksi pelanggan')

@push('styles')
<style>
    .im-detail-grid {
        display: grid;
        grid-template-columns: 1fr 1.45fr;
        gap: 24px;
    }

    .im-info-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .im-info-row {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 14px 16px;
        border: 1px solid var(--im-border);
        border-radius: 14px;
        background: var(--im-surface-alt);
    }

    .im-info-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: var(--im-primary-light);
        color: var(--im-primary);
    }

    .im-info-label {
        font-size: var(--im-fs-sm);
        color: var(--im-text-muted);
        font-weight: 600;
    }

    .im-info-value {
        font-size: 1rem;
        color: var(--im-text);
        font-weight: 700;
        margin-top: 2px;
        word-break: break-word;
    }

    @media (max-width: 960px) {
        .im-detail-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

    <nav class="im-breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('customers.index') }}">Pelanggan</a>
        <span>/</span>
        <span>{{ $customer->customer_code }}</span>
    </nav>

    <section class="im-hero">
        <div class="im-hero-content" style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
            <div style="width: 76px; height: 76px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: 800; background: rgba(255,255,255,0.18); border: 2px solid rgba(245,213,152,0.7);">
                {{ strtoupper(substr($customer->name, 0, 1)) }}
            </div>
            <div>
                <div class="im-hero-badge">
                    <x-icon name="user" size="16" />
                    <span>{{ $customer->membership_status === 'member' ? 'Pelanggan Member' : 'Pelanggan Non-Member' }}</span>
                </div>
                <h1 class="im-hero-title">{{ $customer->name }}</h1>
                <p class="im-hero-desc">{{ $customer->customer_code }} &middot; IntanMitha Collection</p>
            </div>
        </div>

        <div class="im-hero-actions">
            <a href="{{ route('customers.index') }}" class="im-btn im-btn-hero-outline">
                <x-icon name="arrow-left" size="18" />
                <span>Daftar Pelanggan</span>
            </a>
            <a href="{{ route('customers.edit', $customer) }}" class="im-btn im-btn-hero">
                <x-icon name="pencil" size="18" />
                <span>Edit Pelanggan</span>
            </a>
        </div>
    </section>

    <section class="im-stats-grid">
        <article class="im-stat-card">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Transaksi</span>
                <div class="im-stat-icon"><x-icon name="shopping-bag" size="22" /></div>
            </div>
            <div class="im-stat-value">{{ number_format($totalTransactions, 0, ',', '.') }}</div>
            <div class="im-stat-note">Transaksi selesai</div>
        </article>

        <article class="im-stat-card is-teal">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Pembelian</span>
                <div class="im-stat-icon"><x-icon name="wallet" size="22" /></div>
            </div>
            <div class="im-stat-value">Rp {{ number_format($totalPurchases, 0, ',', '.') }}</div>
            <div class="im-stat-note">Akumulasi belanja</div>
        </article>

        <article class="im-stat-card is-gold">
            <div class="im-stat-top">
                <span class="im-stat-label">Rata-rata Transaksi</span>
                <div class="im-stat-icon"><x-icon name="trending-up" size="22" /></div>
            </div>
            <div class="im-stat-value">Rp {{ number_format($averagePurchase, 0, ',', '.') }}</div>
            <div class="im-stat-note">Nilai rata-rata per transaksi</div>
        </article>

        <article class="im-stat-card is-navy">
            <div class="im-stat-top">
                <span class="im-stat-label">Status Aktivitas</span>
                <div class="im-stat-icon"><x-icon name="check-circle-2" size="22" /></div>
            </div>
            <div class="im-stat-value" style="font-size: 1.35rem;">
                {{ $totalTransactions > 0 ? 'Pelanggan Aktif' : 'Belum Bertransaksi' }}
            </div>
            <div class="im-stat-note">Berdasarkan riwayat belanja</div>
        </article>
    </section>

    <div class="im-detail-grid">
        <section class="im-card" style="margin-bottom: 0;">
            <div class="im-card-header">
                <div>
                    <h3 class="im-card-title">
                        <x-icon name="user" size="20" />
                        <span>Informasi Pelanggan</span>
                    </h3>
                    <p class="im-card-sub">Data kontak dan identitas</p>
                </div>
            </div>
            <div class="im-card-body">
                <div class="im-info-list">
                    <div class="im-info-row">
                        <div class="im-info-icon"><x-icon name="tags" size="18" /></div>
                        <div>
                            <div class="im-info-label">Kode Pelanggan</div>
                            <div class="im-info-value im-tabular">{{ $customer->customer_code }}</div>
                        </div>
                    </div>

                    <div class="im-info-row">
                        <div class="im-info-icon"><x-icon name="user" size="18" /></div>
                        <div>
                            <div class="im-info-label">Nama Lengkap</div>
                            <div class="im-info-value">{{ $customer->name }}</div>
                        </div>
                    </div>

                    <div class="im-info-row">
                        <div class="im-info-icon"><x-icon name="phone" size="18" /></div>
                        <div>
                            <div class="im-info-label">Nomor Telepon</div>
                            <div class="im-info-value im-tabular">{{ $customer->phone ?: 'Belum tersedia' }}</div>
                        </div>
                    </div>

                    <div class="im-info-row">
                        <div class="im-info-icon"><x-icon name="mail" size="18" /></div>
                        <div>
                            <div class="im-info-label">Email</div>
                            <div class="im-info-value">{{ $customer->email ?: 'Belum tersedia' }}</div>
                        </div>
                    </div>

                    <div class="im-info-row">
                        <div class="im-info-icon"><x-icon name="map-pin" size="18" /></div>
                        <div>
                            <div class="im-info-label">Alamat</div>
                            <div class="im-info-value">{{ $customer->address ?: 'Belum tersedia' }}</div>
                        </div>
                    </div>

                    <div class="im-info-row">
                        <div class="im-info-icon"><x-icon name="clock" size="18" /></div>
                        <div>
                            <div class="im-info-label">Terdaftar Sejak</div>
                            <div class="im-info-value im-tabular">{{ $customer->created_at->format('d M Y, H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="im-card" style="margin-bottom: 0;">
            <div class="im-card-header">
                <div>
                    <h3 class="im-card-title">
                        <x-icon name="receipt" size="20" />
                        <span>Riwayat Transaksi</span>
                    </h3>
                    <p class="im-card-sub">Aktivitas pembelian pelanggan ini</p>
                </div>
                <span class="im-badge im-badge-primary im-tabular">
                    {{ number_format($customer->sales->count(), 0, ',', '.') }} Riwayat
                </span>
            </div>

            @if ($customer->sales->count() > 0)
                <div class="im-table-wrap">
                    <table class="im-table">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($customer->sales as $sale)
                                <tr>
                                    <td class="im-tabular">
                                        <a href="{{ route('sales.show', $sale) }}" style="color: var(--im-primary); font-weight: 700;">
                                            {{ $sale->invoice_number }}
                                        </a>
                                    </td>
                                    <td class="im-tabular">{{ $sale->sale_date->format('d/m/Y H:i') }}</td>
                                    <td class="im-tabular"><strong>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</strong></td>
                                    <td>
                                        @if ($sale->status === 'completed')
                                            <span class="im-badge im-badge-success">Selesai</span>
                                        @else
                                            <span class="im-badge im-badge-danger">Dibatalkan</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="im-empty">
                    <div class="im-empty-icon"><x-icon name="receipt" size="26" /></div>
                    <h4>Belum Ada Riwayat Transaksi</h4>
                    <p>Riwayat pembelian akan tampil otomatis setelah pelanggan melakukan transaksi.</p>
                </div>
            @endif
        </section>
    </div>

@endsection
