@extends('layouts.app')

@section('title', 'Edit Pengguna | InoMitha')
@section('page-title', 'Edit Pengguna')
@section('page-subtitle', 'Perbarui informasi dan hak akses akun pengguna')

@section('content')

    <nav class="im-breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('users.index') }}">Manajemen Pengguna</a>
        <span>/</span>
        <span>Edit Pengguna</span>
    </nav>

    <section class="im-card" style="max-width: 820px;">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="user-cog" size="20" />
                    <span>Edit Akun: {{ $user->name }}</span>
                </h3>
                <p class="im-card-sub">Perbarui nama, email, role, atau reset password pengguna</p>
            </div>
            <a href="{{ route('users.index') }}" class="im-btn im-btn-secondary im-btn-sm">
                <x-icon name="arrow-left" size="16" />
                <span>Kembali</span>
            </a>
        </div>

        <div class="im-card-body">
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

            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="im-form-grid">
                    <div class="im-field">
                        <label for="name" class="im-label">
                            Nama Pengguna <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="im-input"
                            value="{{ old('name', $user->name) }}"
                            required
                        >
                    </div>

                    <div class="im-field">
                        <label for="email" class="im-label">
                            Email <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="im-input"
                            value="{{ old('email', $user->email) }}"
                            required
                        >
                    </div>

                    <div class="im-field im-field-full">
                        <label for="role" class="im-label">
                            Role Pengguna <span class="im-label-req">*</span>
                        </label>
                        <select id="role" name="role" class="im-select" required>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                                Administrator
                            </option>
                            <option value="kasir" {{ old('role', $user->role) === 'kasir' ? 'selected' : '' }}>
                                Petugas / Kasir
                            </option>
                        </select>
                    </div>

                    <div class="im-field">
                        <label for="password" class="im-label">Password Baru</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="im-input"
                            placeholder="Kosongkan jika tidak ingin mengubah"
                        >
                        <span class="im-help-text">Minimal 8 karakter. Isi hanya jika ingin mengganti password.</span>
                    </div>

                    <div class="im-field">
                        <label for="password_confirmation" class="im-label">Konfirmasi Password Baru</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="im-input"
                            placeholder="Ulangi password baru"
                        >
                    </div>
                </div>

                <div class="im-form-actions">
                    <a href="{{ route('users.index') }}" class="im-btn im-btn-secondary">
                        Batal
                    </a>
                    <button type="submit" class="im-btn im-btn-primary">
                        <x-icon name="check" size="18" />
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </section>

@endsection
