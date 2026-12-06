@extends('layouts.app')

@section('title', 'Pelanggan | InoMitha')
@section('page-title', 'Pelanggan')
@section('page-subtitle', 'Kelola data dan hubungan pelanggan IntanMitha Collection')

@section('content')

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="users" size="16" />
                <span>Customer Relationship Management</span>
            </div>
            <h1 class="im-hero-title">Kelola Pelanggan Lebih Terarah</h1>
            <p class="im-hero-desc">
                Simpan informasi kontak, status keanggotaan, dan pantau riwayat transaksi
                pelanggan IntanMitha Collection.
            </p>
        </div>

        <div class="im-hero-actions">
            <a href="{{ route('customers.create') }}" class="im-btn im-btn-hero">
                <x-icon name="plus" size="18" />
                <span>Tambah Pelanggan</span>
            </a>
        </div>
    </section>

    <section class="im-stats-grid im-stats-grid-3">
        <article class="im-stat-card">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Pelanggan</span>
                <div class="im-stat-icon">
                    <x-icon name="users" size="22" />
                </div>
            </div>
            <div class="im-stat-value">{{ number_format($totalCustomers, 0, ',', '.') }}</div>
            <div class="im-stat-note">Seluruh pelanggan terdaftar</div>
        </article>

        <article class="im-stat-card is-gold">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Member</span>
                <div class="im-stat-icon">
                    <x-icon name="star" size="22" />
                </div>
            </div>
            <div class="im-stat-value">{{ number_format($totalMembers, 0, ',', '.') }}</div>
            <div class="im-stat-note">Pelanggan dengan status member</div>
        </article>

        <article class="im-stat-card is-teal">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Non-Member</span>
                <div class="im-stat-icon">
                    <x-icon name="user" size="22" />
                </div>
            </div>
            <div class="im-stat-value">{{ number_format($totalNonMembers, 0, ',', '.') }}</div>
            <div class="im-stat-note">Pelanggan reguler / non-member</div>
        </article>
    </section>

    <section class="im-card">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="users" size="20" />
                    <span>Daftar Pelanggan</span>
                </h3>
                <p class="im-card-sub">Kelola informasi, status keanggotaan, dan riwayat pembelian</p>
            </div>

            <form action="{{ route('customers.index') }}" method="GET" class="im-filter-bar">
                <div style="min-width: 260px;">
                    <input
                        type="text"
                        name="search"
                        class="im-input"
                        value="{{ $search }}"
                        placeholder="Cari kode, nama, telepon, atau email..."
                        autocomplete="off"
                    >
                </div>
                <button type="submit" class="im-btn im-btn-primary">
                    <x-icon name="search" size="18" />
                    <span>Cari</span>
                </button>
                @if ($search)
                    <a href="{{ route('customers.index') }}" class="im-btn im-btn-secondary">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        @if ($search)
            <div style="padding: 14px 24px; background: var(--im-primary-light); border-bottom: 1px solid var(--im-border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                <span>Hasil pencarian untuk <strong>"{{ $search }}"</strong></span>
                <span class="im-badge im-badge-primary im-tabular">{{ number_format($customers->total(), 0, ',', '.') }} data ditemukan</span>
            </div>
        @endif

        @if ($customers->count() > 0)
            <div class="im-table-wrap">
                <table class="im-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Kontak</th>
                            <th>Alamat</th>
                            <th>Status</th>
                            <th>Transaksi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $customer)
                            <tr>
                                <td class="im-tabular">
                                    <span class="im-badge im-badge-neutral">{{ $customer->customer_code }}</span>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div class="im-avatar">
                                            {{ strtoupper(substr($customer->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 700;">{{ $customer->name }}</div>
                                            <div style="font-size: 0.875rem; color: var(--im-text-muted);">
                                                {{ $customer->email ?: 'Email belum tersedia' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 600;" class="im-tabular">{{ $customer->phone ?: '-' }}</div>
                                    <div style="font-size: 0.875rem; color: var(--im-text-muted);">
                                        {{ $customer->email ?: 'Tidak ada email' }}
                                    </div>
                                </td>
                                <td style="max-width: 240px;">
                                    {{ $customer->address ? \Illuminate\Support\Str::limit($customer->address, 60) : 'Alamat belum tersedia' }}
                                </td>
                                <td>
                                    @if ($customer->membership_status === 'member')
                                        <span class="im-badge im-badge-gold" style="background: var(--im-gold-light); color: var(--im-gold-dark); border-color: var(--im-gold-border);">
                                            <x-icon name="star" size="14" />
                                            <span>Member</span>
                                        </span>
                                    @else
                                        <span class="im-badge im-badge-neutral">Non-Member</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($customer->completed_sales_count > 0)
                                        <span class="im-badge im-badge-teal im-tabular">
                                            {{ $customer->completed_sales_count }} transaksi
                                        </span>
                                    @else
                                        <span class="im-badge im-badge-neutral">Belum ada</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="im-table-actions">
                                        <a href="{{ route('customers.show', $customer) }}" class="im-btn im-btn-secondary im-btn-sm" title="Lihat Detail">
                                            <x-icon name="eye" size="16" />
                                            <span>Detail</span>
                                        </a>
                                        <a href="{{ route('customers.edit', $customer) }}" class="im-btn im-btn-secondary im-btn-sm" title="Edit Pelanggan">
                                            <x-icon name="pencil" size="16" />
                                            <span>Edit</span>
                                        </a>
                                        @if (auth()->user()->isAdmin())
                                            <button
                                                type="button"
                                                class="im-btn im-btn-danger im-btn-sm delete-customer-button"
                                                title="Hapus Pelanggan"
                                                data-customer-name="{{ $customer->name }}"
                                                data-delete-url="{{ route('customers.destroy', $customer) }}"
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

            @if ($customers->hasPages())
                <div class="im-pagination">
                    {{ $customers->links() }}
                </div>
            @endif
        @else
            <div class="im-empty">
                <div class="im-empty-icon">
                    <x-icon name="users" size="26" />
                </div>
                <h4>Data Pelanggan Tidak Ditemukan</h4>
                <p>Belum ada data pelanggan atau tidak ada hasil yang cocok dengan pencarian Anda.</p>
                <a href="{{ route('customers.create') }}" class="im-btn im-btn-primary">
                    <x-icon name="plus" size="18" />
                    <span>Tambah Pelanggan Baru</span>
                </a>
            </div>
        @endif
    </section>

    @if (auth()->user()->isAdmin())
        <div class="im-modal-overlay" id="deleteCustomerModal" aria-hidden="true">
            <div class="im-modal" role="dialog" aria-modal="true" aria-labelledby="deleteCustomerTitle">
                <button type="button" class="im-modal-close" id="closeDeleteCustomerModal" aria-label="Tutup">
                    <x-icon name="x" size="18" />
                </button>

                <div class="im-modal-icon" style="background: linear-gradient(135deg, var(--im-danger), #e11d48);">
                    <x-icon name="trash-2" size="24" />
                </div>

                <h3 class="im-modal-title" id="deleteCustomerTitle">Hapus Pelanggan?</h3>
                <p class="im-modal-desc">
                    Apakah Anda yakin ingin menghapus pelanggan <strong id="deleteCustomerName">ini</strong>? Tindakan ini tidak dapat dibatalkan.
                </p>

                <form id="deleteCustomerForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="im-modal-actions">
                        <button type="button" class="im-btn im-btn-secondary" id="cancelDeleteCustomer">Batal</button>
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
    const modal = document.getElementById('deleteCustomerModal');
    const form = document.getElementById('deleteCustomerForm');
    const nameEl = document.getElementById('deleteCustomerName');
    const closeBtn = document.getElementById('closeDeleteCustomerModal');
    const cancelBtn = document.getElementById('cancelDeleteCustomer');

    function closeModal() {
        if (!modal) return;
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('.delete-customer-button').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!modal || !form) return;
            form.setAttribute('action', btn.dataset.deleteUrl);
            if (nameEl) nameEl.textContent = btn.dataset.customerName;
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
