@extends('layouts.app')

@section('title', 'Riwayat Aktivitas | InoMitha')
@section('page-title', 'Riwayat Aktivitas')
@section('page-subtitle', 'Pantau aktivitas pengguna pada sistem InoMitha')

@push('styles')
<style>
    .activity-page {
        width: 100%;
    }

    .activity-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 24px;
    }

    .activity-heading h3 {
        color: #65364d;
        font-size: 17px;
        margin-bottom: 5px;
    }

    .activity-heading p {
        color: #947e89;
        font-size: 11px;
    }

    .activity-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .activity-stat-card {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 21px;
        border: 1px solid #eee3e8;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 4px 15px rgba(90, 49, 70, 0.035);
    }

    .activity-stat-icon {
        width: 47px;
        height: 47px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        color: #8f4667;
        background: #f7e8ee;
        font-size: 21px;
    }

    .activity-stat-label {
        color: #947e89;
        font-size: 11px;
        margin-bottom: 6px;
    }

    .activity-stat-value {
        color: #65364d;
        font-size: 23px;
        font-weight: 700;
    }

    .activity-card {
        overflow: hidden;
        border: 1px solid #eee3e8;
        border-radius: 15px;
        background: #ffffff;
        box-shadow: 0 4px 15px rgba(90, 49, 70, 0.035);
    }

    .activity-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 21px 23px;
        border-bottom: 1px solid #f0e6eb;
    }

    .activity-card-header h3 {
        color: #65364d;
        font-size: 14px;
    }

    .activity-card-header p {
        margin-top: 5px;
        color: #947e89;
        font-size: 10px;
    }

    .activity-count {
        padding: 7px 11px;
        border-radius: 20px;
        color: #8f4667;
        background: #f7e8ee;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .activity-filter {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr 1fr 1fr;
        gap: 11px;
        padding: 19px 23px;
        border-bottom: 1px solid #f0e6eb;
        background: #fdfbfd;
    }

    .filter-group {
        min-width: 0;
    }

    .filter-group label {
        display: block;
        margin-bottom: 7px;
        color: #765968;
        font-size: 10px;
        font-weight: 700;
    }

    .filter-control {
        width: 100%;
        height: 38px;
        padding: 0 10px;
        outline: none;
        border: 1px solid #eadde4;
        border-radius: 8px;
        color: #604353;
        background: #ffffff;
        font-size: 10px;
    }

    .filter-control:focus {
        border-color: #bd6688;
        box-shadow: 0 0 0 3px rgba(189, 102, 136, 0.09);
    }

    .filter-actions {
        display: flex;
        align-items: flex-end;
        gap: 7px;
    }

    .filter-button,
    .reset-button {
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 13px;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
        white-space: nowrap;
    }

    .filter-button {
        border: 1px solid #8f4667;
        color: #ffffff;
        background: #8f4667;
    }

    .filter-button:hover {
        background: #65364d;
    }

    .reset-button {
        border: 1px solid #eadde4;
        color: #765968;
        background: #ffffff;
    }

    .reset-button:hover {
        border-color: #bd6688;
        color: #8f4667;
    }

    .activity-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .activity-table {
        width: 100%;
        min-width: 760px;
        border-collapse: collapse;
    }

    .activity-table th {
        padding: 14px 17px;
        color: #947e89;
        background: #fdfbfd;
        font-size: 10px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
    }

    .activity-table td {
        padding: 16px 17px;
        border-top: 1px solid #f2eaf0;
        color: #604353;
        font-size: 11px;
        vertical-align: middle;
    }

    .activity-table tbody tr:hover {
        background: #fdf9fb;
    }

    .activity-user {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .activity-avatar {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        color: #ffffff;
        background: linear-gradient(135deg, #8f4667, #bd6688);
        font-size: 12px;
        font-weight: 700;
    }

    .activity-user-info strong {
        display: block;
        color: #65364d;
        font-size: 11px;
    }

    .activity-user-info span {
        display: block;
        margin-top: 4px;
        color: #a18b96;
        font-size: 9px;
    }

    .activity-badge {
        display: inline-flex;
        padding: 6px 9px;
        border-radius: 20px;
        color: #8f4667;
        background: #f7e8ee;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    .activity-description {
        max-width: 260px;
        line-height: 1.6;
        color: #765968;
    }

    .activity-date {
        color: #765968;
        white-space: nowrap;
        line-height: 1.6;
    }

    .activity-empty {
        padding: 55px 20px;
        text-align: center;
    }

    .activity-empty-icon {
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        border-radius: 17px;
        color: #8f4667;
        background: #f7e8ee;
        font-size: 25px;
    }

    .activity-empty h4 {
        margin-bottom: 7px;
        color: #65364d;
        font-size: 14px;
    }

    .activity-empty p {
        color: #947e89;
        font-size: 11px;
        line-height: 1.6;
    }

    .activity-pagination {
        padding: 17px 22px;
        border-top: 1px solid #f0e6eb;
    }

    .activity-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .activity-pagination nav p {
        font-size: 10px;
    }

    .activity-pagination nav span,
    .activity-pagination nav a {
        font-size: 11px;
    }

    @media (max-width: 1100px) {
        .activity-filter {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .activity-stats {
            grid-template-columns: 1fr;
        }

        .activity-filter {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .activity-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media (max-width: 450px) {
        .activity-filter {
            grid-template-columns: 1fr;
        }

        .activity-card-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')

<div class="activity-page">

    {{-- HEADER --}}
    <div class="activity-header">

        <div class="activity-heading">
            <h3>Aktivitas Pengguna</h3>
            <p>
                Pantau dan periksa aktivitas yang dilakukan oleh Admin maupun Petugas.
            </p>
        </div>

    </div>


    {{-- STATISTIK --}}
    <div class="activity-stats">

        <div class="activity-stat-card">

            <div class="activity-stat-icon">
                ▤
            </div>

            <div>
                <div class="activity-stat-label">
                    Total Seluruh Aktivitas
                </div>

                <div class="activity-stat-value">
                    {{ number_format($totalActivities, 0, ',', '.') }}
                </div>
            </div>

        </div>


        <div class="activity-stat-card">

            <div class="activity-stat-icon">
                ◷
            </div>

            <div>
                <div class="activity-stat-label">
                    Aktivitas Hari Ini
                </div>

                <div class="activity-stat-value">
                    {{ number_format($todayActivities, 0, ',', '.') }}
                </div>
            </div>

        </div>

    </div>


    {{-- TABEL RIWAYAT AKTIVITAS --}}
    <div class="activity-card">

        <div class="activity-card-header">

            <div>
                <h3>Daftar Riwayat Aktivitas</h3>
                <p>Informasi aktivitas yang tercatat di sistem InoMitha.</p>
            </div>

            <div class="activity-count">
                {{ $activityLogs->total() }} Data
            </div>

        </div>


        {{-- FILTER DAN PENCARIAN --}}
        <form
            action="{{ route('activity-logs.index') }}"
            method="GET"
            class="activity-filter"
        >

            <div class="filter-group">
                <label for="search">Pencarian</label>

                <input
                    type="text"
                    name="search"
                    id="search"
                    class="filter-control"
                    placeholder="Nama atau aktivitas..."
                    value="{{ request('search') }}"
                >
            </div>


            <div class="filter-group">
                <label for="user_id">Pengguna</label>

                <select
                    name="user_id"
                    id="user_id"
                    class="filter-control"
                >
                    <option value="">Semua Pengguna</option>

                    @foreach ($users as $user)
                        <option
                            value="{{ $user->id }}"
                            {{ request('user_id') == $user->id ? 'selected' : '' }}
                        >
                            {{ $user->name }}
                        </option>
                    @endforeach

                </select>
            </div>


            <div class="filter-group">
                <label for="action">Jenis Aktivitas</label>

                <select
                    name="action"
                    id="action"
                    class="filter-control"
                >
                    <option value="">Semua Aktivitas</option>

                    @foreach ($actions as $action)
                        <option
                            value="{{ $action }}"
                            {{ request('action') == $action ? 'selected' : '' }}
                        >
                            {{ ucwords(str_replace(['_', '-'], ' ', $action)) }}
                        </option>
                    @endforeach

                </select>
            </div>


            <div class="filter-group">
                <label for="date_from">Dari Tanggal</label>

                <input
                    type="date"
                    name="date_from"
                    id="date_from"
                    class="filter-control"
                    value="{{ request('date_from') }}"
                >
            </div>


            <div class="filter-group">
                <label for="date_to">Sampai Tanggal</label>

                <input
                    type="date"
                    name="date_to"
                    id="date_to"
                    class="filter-control"
                    value="{{ request('date_to') }}"
                >
            </div>


            <div class="filter-actions">

                <button type="submit" class="filter-button">
                    Cari
                </button>

                <a
                    href="{{ route('activity-logs.index') }}"
                    class="reset-button"
                >
                    Reset
                </a>

            </div>

        </form>


        {{-- TABEL --}}
        <div class="activity-table-wrapper">

            <table class="activity-table">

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

                        <tr>

                            <td>
                                {{ $activityLogs->firstItem() + $loop->index }}
                            </td>


                            {{-- PENGGUNA --}}
                            <td>

                                <div class="activity-user">

                                    <div class="activity-avatar">
                                        {{ strtoupper(substr(optional($log->user)->name ?? 'U', 0, 1)) }}
                                    </div>

                                    <div class="activity-user-info">

                                        <strong>
                                            {{ optional($log->user)->name ?? 'Pengguna tidak tersedia' }}
                                        </strong>

                                        <span>
                                            {{ optional($log->user)->role ? ucfirst($log->user->role) : 'Akun tidak tersedia' }}
                                        </span>

                                    </div>

                                </div>

                            </td>


                            {{-- JENIS AKTIVITAS --}}
                            <td>
                                <span class="activity-badge">
                                    {{ ucwords(str_replace(['_', '-'], ' ', $log->action)) }}
                                </span>
                            </td>


                            {{-- KETERANGAN --}}
                            <td>
                                <div class="activity-description">
                                    {{ $log->description ?: 'Tidak ada keterangan' }}
                                </div>
                            </td>


                            {{-- WAKTU --}}
                            <td>
                                <div class="activity-date">
                                    {{ $log->created_at->format('d/m/Y') }}
                                    <br>
                                    {{ $log->created_at->format('H:i:s') }}
                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5">

                                <div class="activity-empty">

                                    <div class="activity-empty-icon">
                                        ▤
                                    </div>

                                    <h4>Belum Ada Aktivitas</h4>

                                    <p>
                                        Belum ada riwayat aktivitas yang tercatat.
                                        Aktivitas pengguna akan muncul di halaman ini
                                        setelah pencatatan aktivitas diaktifkan.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if ($activityLogs->hasPages())

            <div class="activity-pagination">
                {{ $activityLogs->links() }}
            </div>

        @endif

    </div>

</div>

@endsection
