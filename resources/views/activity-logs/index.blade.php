@extends('layouts.app')

@section('title', 'Riwayat Aktivitas | InoMitha')
@section('page-title', 'Riwayat Aktivitas')
@section('page-subtitle', 'Pantau seluruh aktivitas pengguna pada sistem InoMitha')

@section('content')

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="history" size="16" />
                <span>Audit &amp; Monitoring</span>
            </div>
            <h1 class="im-hero-title">Riwayat Aktivitas Sistem</h1>
            <p class="im-hero-desc">
                Pantau seluruh log aktivitas yang dilakukan oleh Administrator maupun
                Petugas untuk menjaga transparansi dan keamanan operasional.
            </p>
        </div>
    </section>

    <section class="im-stats-grid im-stats-grid-2">
        <article class="im-stat-card">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Seluruh Aktivitas</span>
                <div class="im-stat-icon">
                    <x-icon name="history" size="22" />
                </div>
            </div>
            <div class="im-stat-value">{{ number_format($totalActivities, 0, ',', '.') }}</div>
            <div class="im-stat-note">Total catatan aktivitas tersimpan</div>
        </article>

        <article class="im-stat-card is-teal">
            <div class="im-stat-top">
                <span class="im-stat-label">Aktivitas Hari Ini</span>
                <div class="im-stat-icon">
                    <x-icon name="clock" size="22" />
                </div>
            </div>
            <div class="im-stat-value">{{ number_format($todayActivities, 0, ',', '.') }}</div>
            <div class="im-stat-note">Aktivitas yang tercatat pada hari ini</div>
        </article>
    </section>

    <section class="im-card">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="filter" size="20" />
                    <span>Filter &amp; Daftar Riwayat Aktivitas</span>
                </h3>
                <p class="im-card-sub">Cari berdasarkan nama pengguna, jenis aktivitas, atau rentang tanggal</p>
            </div>
            <span class="im-badge im-badge-primary im-tabular">
                {{ number_format($activityLogs->total(), 0, ',', '.') }} Data
            </span>
        </div>

        <div class="im-card-body" style="border-bottom: 1px solid var(--im-border);">
            <form action="{{ route('activity-logs.index') }}" method="GET" class="im-filter-bar">
                <div class="im-filter-group">
                    <label for="search" class="im-label">Pencarian</label>
                    <input
                        type="text"
                        name="search"
                        id="search"
                        class="im-input"
                        placeholder="Nama atau keterangan..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="im-filter-group">
                    <label for="user_id" class="im-label">Pengguna</label>
                    <select name="user_id" id="user_id" class="im-select">
                        <option value="">Semua Pengguna</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="im-filter-group">
                    <label for="action" class="im-label">Jenis Aktivitas</label>
                    <select name="action" id="action" class="im-select">
                        <option value="">Semua Aktivitas</option>
                        @foreach ($actions as $action)
                            <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                {{ ucwords(str_replace(['_', '-'], ' ', $action)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="im-filter-group">
                    <label for="date_from" class="im-label">Dari Tanggal</label>
                    <input type="date" name="date_from" id="date_from" class="im-input" value="{{ request('date_from') }}">
                </div>

                <div class="im-filter-group">
                    <label for="date_to" class="im-label">Sampai Tanggal</label>
                    <input type="date" name="date_to" id="date_to" class="im-input" value="{{ request('date_to') }}">
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="im-btn im-btn-primary">
                        <x-icon name="search" size="18" />
                        <span>Cari</span>
                    </button>
                    <a href="{{ route('activity-logs.index') }}" class="im-btn im-btn-secondary">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="im-table-wrap">
            <table class="im-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengguna</th>
                        <th>Aktivitas</th>
                        <th>Keterangan</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activityLogs as $log)
                        @php
                            $actionLower = strtolower($log->action ?? '');
                            $badgeClass = 'im-badge-primary';
                            if (str_contains($actionLower, 'login')) $badgeClass = 'im-badge-teal';
                            elseif (str_contains($actionLower, 'delete') || str_contains($actionLower, 'cancel')) $badgeClass = 'im-badge-danger';
                            elseif (str_contains($actionLower, 'create') || str_contains($actionLower, 'store')) $badgeClass = 'im-badge-success';
                            elseif (str_contains($actionLower, 'update') || str_contains($actionLower, 'edit')) $badgeClass = 'im-badge-warning';
                        @endphp
                        <tr>
                            <td class="im-tabular">{{ $activityLogs->firstItem() + $loop->index }}</td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div class="im-avatar">
                                        {{ strtoupper(substr(optional($log->user)->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 700;">{{ optional($log->user)->name ?? 'Pengguna tidak tersedia' }}</div>
                                        <div style="font-size: 0.875rem; color: var(--im-text-muted);">
                                            {{ optional($log->user)->role === 'admin' ? 'Administrator' : (optional($log->user)->role ? 'Petugas' : 'Akun tidak tersedia') }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="im-badge {{ $badgeClass }}">
                                    {{ ucwords(str_replace(['_', '-'], ' ', $log->action)) }}
                                </span>
                            </td>
                            <td>{{ $log->description ?: 'Tidak ada keterangan' }}</td>
                            <td class="im-tabular">
                                <div style="font-weight: 700;">{{ $log->created_at->format('d M Y') }}</div>
                                <div style="font-size: 0.875rem; color: var(--im-text-muted);">{{ $log->created_at->format('H:i:s') }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="im-empty">
                                    <div class="im-empty-icon">
                                        <x-icon name="history" size="26" />
                                    </div>
                                    <h4>Belum Ada Aktivitas</h4>
                                    <p>Belum ada riwayat aktivitas yang sesuai dengan filter atau pencatatan saat ini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($activityLogs->hasPages())
            <div class="im-pagination">
                {{ $activityLogs->links() }}
            </div>
        @endif
    </section>

@endsection
