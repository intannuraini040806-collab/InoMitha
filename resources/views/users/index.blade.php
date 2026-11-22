@extends('layouts.app')

@section('title', 'Manajemen Pengguna | InoMitha')
@section('page-title', 'Manajemen Pengguna')
@section('page-subtitle', 'Kelola akun Admin dan Kasir InoMitha')

@section('content')

<style>
    .users-page { color: #4f3944; }

    .users-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .users-heading h3 {
        color: #65364d;
        font-size: 17px;
        margin-bottom: 5px;
    }

    .users-heading p {
        color: #947e89;
        font-size: 11px;
    }

    .btn-add-user {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 16px;
        border: none;
        border-radius: 9px;
        color: white;
        background: linear-gradient(135deg, #8f4667, #bd6688);
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .users-card {
        overflow: hidden;
        border: 1px solid #eee3e8;
        border-radius: 14px;
        background: white;
        box-shadow: 0 4px 15px rgba(80,40,58,.035);
    }

    .users-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 18px 20px;
        border-bottom: 1px solid #f0e7eb;
    }

    .users-card-header h4 {
        color: #65364d;
        font-size: 13px;
    }

    .users-card-header span {
        color: #947e89;
        font-size: 10px;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .users-table th {
        padding: 14px 18px;
        color: #947e89;
        background: #fdf9fb;
        font-size: 10px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
    }

    .users-table td {
        padding: 15px 18px;
        border-top: 1px solid #f3ebef;
        font-size: 11px;
        vertical-align: middle;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-avatar {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 10px;
        color: white;
        background: linear-gradient(135deg, #8f4667, #bd6688);
        font-size: 12px;
        font-weight: 700;
    }

    .user-info strong {
        display: block;
        color: #65364d;
        font-size: 11px;
        margin-bottom: 3px;
    }

    .user-info small {
        color: #a18b96;
        font-size: 9px;
    }

    .role-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 700;
    }

    .role-admin {
        color: #8f4667;
        background: #f7e8ee;
    }

    .role-kasir {
        color: #54765d;
        background: #eaf5ed;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .btn-action {
        display: inline-block;
        padding: 7px 10px;
        border-radius: 7px;
        font-size: 9px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        border: 1px solid transparent;
        white-space: nowrap;
    }

    .btn-edit {
        color: #8f4667;
        background: #f9edf2;
        border-color: #f0dce5;
    }

    .btn-delete {
        color: #a34b58;
        background: #fff1f2;
        border-color: #f3d9dc;
    }

    .btn-disabled {
        color: #947e89;
        background: #f5f1f3;
        cursor: not-allowed;
    }

    .empty-users {
        padding: 45px 20px;
        color: #947e89;
        text-align: center;
        font-size: 11px;
    }

    .pagination-wrapper {
        padding: 15px 20px;
        border-top: 1px solid #f0e7eb;
        font-size: 11px;
    }

    .alert-success,
    .alert-error {
        margin-bottom: 15px;
        padding: 12px 15px;
        border-radius: 9px;
        font-size: 11px;
    }

    .alert-success {
        border: 1px solid #d4e9d9;
        color: #54765d;
        background: #eff8f1;
    }

    .alert-error {
        border: 1px solid #f0d5dc;
        color: #8d4356;
        background: #fff2f5;
    }

    @media (max-width: 600px) {
        .users-heading {
            align-items: flex-start;
        }

        .btn-add-user {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="users-page">

    <div class="users-heading">
        <div>
            <h3>Daftar Pengguna</h3>
            <p>Kelola akun yang memiliki akses ke sistem InoMitha.</p>
        </div>

        <a href="{{ route('users.create') }}" class="btn-add-user">
            <span>＋</span>
            Tambah Pengguna
        </a>
    </div>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="users-card">

        <div class="users-card-header">
            <h4>Data Pengguna</h4>
            <span>Total {{ $users->total() }} pengguna</span>
        </div>

        <div class="table-wrapper">
            <table class="users-table">

                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>PENGGUNA</th>
                        <th>ROLE</th>
                        <th>TANGGAL DIBUAT</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                {{ $users->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <strong>{{ $user->name }}</strong>
                                        <small>{{ $user->email }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                @if ($user->role === 'admin')
                                    <span class="role-badge role-admin">
                                        Admin
                                    </span>
                                @else
                                    <span class="role-badge role-kasir">
                                        Kasir
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $user->created_at?->format('d M Y') ?? '-' }}
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a
                                        href="{{ route('users.edit', $user->id) }}"
                                        class="btn-action btn-edit"
                                    >
                                        Edit
                                    </a>

                                    @if (auth()->id() !== $user->id)

                                        <form
                                            action="{{ route('users.destroy', $user->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn-action btn-delete"
                                            >
                                                Hapus
                                            </button>
                                        </form>

                                    @else

                                        <button
                                            type="button"
                                            class="btn-action btn-disabled"
                                            disabled
                                            title="Akun yang sedang digunakan tidak dapat dihapus"
                                        >
                                            Akun Aktif
                                        </button>

                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5">
                                <div class="empty-users">
                                    Belum ada data pengguna.
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        @if ($users->hasPages())
            <div class="pagination-wrapper">
                {{ $users->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
