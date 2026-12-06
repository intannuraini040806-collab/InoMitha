@extends('layouts.app')

@section('title', 'Riwayat Persediaan | InoMitha')
@section('page-title', 'Riwayat Persediaan')
@section('page-subtitle', 'Catatan lengkap seluruh pergerakan stok masuk dan keluar')

@section('content')

    <nav class="im-breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('inventory.index') }}">Persediaan</a>
        <span>/</span>
        <span>Riwayat Persediaan</span>
    </nav>

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="history" size="16" />
                <span>Inventory History</span>
            </div>
            <h1 class="im-hero-title">Riwayat Pergerakan Stok</h1>
            <p class="im-hero-desc">
                Pantau seluruh aktivitas stok masuk dan stok keluar IntanMitha Collection
                lengkap dengan jumlah, sumber transaksi, keterangan, dan penanggung jawab.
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

    <section class="im-card">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="history" size="20" />
                    <span>Aktivitas Persediaan</span>
                </h3>
                <p class="im-card-sub">Riwayat pergerakan stok terbaru ditampilkan terlebih dahulu</p>
            </div>
            <a href="{{ route('inventory.index') }}" class="im-btn im-btn-secondary im-btn-sm">
                <x-icon name="arrow-left" size="16" />
                <span>Daftar Persediaan</span>
            </a>
        </div>

        <div class="im-card-body" style="border-bottom: 1px solid var(--im-border);">
            <form action="{{ route('inventory.history') }}" method="GET" class="im-filter-bar">
                <div class="im-filter-group">
                    <label for="search" class="im-label">Pencarian</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        class="im-input"
                        placeholder="Cari kode, produk, atau keterangan..."
                    >
                </div>

                <div class="im-filter-group">
                    <label for="type" class="im-label">Jenis Pergerakan</label>
                    <select name="type" id="type" class="im-select">
                        <option value="">Semua Pergerakan</option>
                        <option value="in" {{ $type === 'in' ? 'selected' : '' }}>Stok Masuk</option>
                        <option value="out" {{ $type === 'out' ? 'selected' : '' }}>Stok Keluar</option>
                    </select>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="im-btn im-btn-primary">
                        <x-icon name="search" size="18" />
                        <span>Terapkan</span>
                    </button>
                    <a href="{{ route('inventory.history') }}" class="im-btn im-btn-secondary">Reset</a>
                </div>
            </form>
        </div>

        @if ($movements->count() > 0)
            <div class="im-table-wrap">
                <table class="im-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Sumber</th>
                            <th>Keterangan</th>
                            <th>Pengguna</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($movements as $movement)
                            <tr>
                                <td>
                                    <div style="font-weight: 700;">{{ $movement->product->name }}</div>
                                    <div style="font-size: 0.875rem; color: var(--im-text-muted);" class="im-tabular">
                                        {{ $movement->product->product_code }}
                                        @if ($movement->product->category)
                                            &middot; {{ $movement->product->category->name }}
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if ($movement->movement_type === 'in')
                                        <span class="im-badge im-badge-success">
                                            <x-icon name="arrow-down-left" size="15" />
                                            <span>Stok Masuk</span>
                                        </span>
                                    @elseif ($movement->movement_type === 'out')
                                        <span class="im-badge im-badge-danger">
                                            <x-icon name="arrow-up-right" size="15" />
                                            <span>Stok Keluar</span>
                                        </span>
                                    @else
                                        <span class="im-badge im-badge-info">Penyesuaian</span>
                                    @endif
                                </td>
                                <td class="im-tabular">
                                    @if ($movement->movement_type === 'in')
                                        <strong style="color: var(--im-success);">+{{ number_format($movement->quantity, 0, ',', '.') }}</strong>
                                    @elseif ($movement->movement_type === 'out')
                                        <strong style="color: var(--im-danger);">-{{ number_format($movement->quantity, 0, ',', '.') }}</strong>
                                    @else
                                        <strong>{{ number_format($movement->quantity, 0, ',', '.') }}</strong>
                                    @endif
                                    <span style="color: var(--im-text-muted); font-size: 0.875rem;">unit</span>
                                </td>
                                <td>
                                    @if ($movement->sale_id && $movement->movement_type === 'in' && str_contains(strtolower($movement->notes ?? ''), 'pembatalan'))
                                        <span class="im-badge im-badge-warning">Pembatalan Penjualan</span>
                                    @elseif ($movement->sale_id)
                                        <span class="im-badge im-badge-primary">Penjualan</span>
                                    @else
                                        <span class="im-badge im-badge-neutral">Persediaan</span>
                                    @endif
                                </td>
                                <td style="max-width: 280px;">
                                    @if ($movement->notes)
                                        {{ $movement->notes }}
                                    @elseif ($movement->sale)
                                        Penjualan {{ $movement->sale->invoice_number }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $movement->user?->name ?? '-' }}</td>
                                <td class="im-tabular">
                                    <div style="font-weight: 700;">{{ $movement->created_at->format('d M Y') }}</div>
                                    <div style="font-size: 0.875rem; color: var(--im-text-muted);">{{ $movement->created_at->format('H:i') }} WIB</div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($movements->hasPages())
                <div class="im-pagination">
                    {{ $movements->links() }}
                </div>
            @endif
        @else
            <div class="im-empty">
                <div class="im-empty-icon"><x-icon name="history" size="26" /></div>
                <h4>Belum Ada Riwayat Pergerakan Stok</h4>
                <p>Aktivitas stok masuk dan stok keluar akan tampil di sini.</p>
            </div>
        @endif
    </section>

@endsection
