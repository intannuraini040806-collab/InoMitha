@extends('layouts.app')

@section('title', 'Manajemen Pengguna | InoMitha')
@section('page-title', 'Manajemen Pengguna')
@section('page-subtitle', 'Kelola akun Admin dan Petugas InoMitha')

@section('content')

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="user-cog" size="16" />
                <span>Kontrol Akses Sistem</span>
            </div>
            <h1 class="im-hero-title">Manajemen Pengguna</h1>
            <p class="im-hero-desc">
                Kelola akun Administrator dan Petugas yang memiliki akses ke sistem
                IntanMitha Collection.
            </p>
        </div>

        <div class="im-hero-actions">
            <a href="{{ route('users.create') }}" class="im-btn im-btn-hero">
                <x-icon name="plus" size="18" />
                <span>Tambah Pengguna</span>
            </a>
        </div>
    </section>

    @if ($errors->any())
        <div class="im-flash im-flash-error">
            <span class="im-flash-icon">
                <x-icon name="alert-circle" size="20" />
            </span>
            <div>
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <section class="im-card">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="users" size="20" />
                    <span>Daftar Akun Pengguna</span>
                </h3>
                <p class="im-card-sub">Total {{ number_format($users->total(), 0, ',', '.') }} pengguna terdaftar</p>
            </div>
            <span class="im-badge im-badge-primary im-tabular">
                {{ $users->total() }} Pengguna
            </span>
        </div>

        <div class="im-table-wrap">
            <table class="im-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="im-tabular">{{ $users->firstItem() + $loop->index }}</td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div class="im-avatar">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; color: var(--im-text);">{{ $user->name }}</div>
                                        <div style="font-size: 0.875rem; color: var(--im-text-muted);">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($user->role === 'admin')
                                    <span class="im-badge im-badge-primary">
                                        <x-icon name="shield-check" size="15" />
                                        <span>Administrator</span>
                                    </span>
                                @else
                                    <span class="im-badge im-badge-teal">
                                        <x-icon name="user" size="15" />
                                        <span>Petugas / Kasir</span>
                                    </span>
                                @endif
                            </td>
                            <td class="im-tabular">{{ $user->created_at?->format('d M Y') ?? '-' }}</td>
                            <td>
                                <div class="im-table-actions">
                                    <a href="{{ route('users.edit', $user->id) }}" class="im-btn im-btn-secondary im-btn-sm">
                                        <x-icon name="pencil" size="16" />
                                        <span>Edit</span>
                                    </a>

                                    @if (auth()->id() !== $user->id)
                                        <form
                                            action="{{ route('users.destroy', $user->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="im-btn im-btn-danger im-btn-sm">
                                                <x-icon name="trash-2" size="16" />
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    @else
                                        <span class="im-badge im-badge-neutral">Akun Aktif</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="im-empty">
                                    <div class="im-empty-icon">
                                        <x-icon name="users" size="26" />
                                    </div>
                                    <h4>Belum Ada Pengguna</h4>
                                    <p>Tambahkan pengguna baru untuk memberikan akses ke sistem.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="im-pagination">
                {{ $users->links() }}
            </div>
        @endif
    </section>

@endsection
