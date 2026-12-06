@extends('layouts.app')

@section('title', 'Tambah Pengguna | InoMitha')
@section('page-title', 'Tambah Pengguna')
@section('page-subtitle', 'Buat akun Petugas / Kasir baru di InoMitha')

@section('content')

    <nav class="im-breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('users.index') }}">Manajemen Pengguna</a>
        <span>/</span>
        <span>Tambah Pengguna</span>
    </nav>

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="user-cog" size="16" />
                <span>Akun Baru</span>
            </div>
            <h1 class="im-hero-title">Tambah Pengguna Baru</h1>
            <p class="im-hero-desc">
                Lengkapi identitas dan kredensial akun untuk menambahkan pengguna ke sistem InoMitha.
            </p>
        </div>
        <div class="im-hero-actions">
            <a href="{{ route('users.index') }}" class="im-btn im-btn-hero-outline">
                <x-icon name="arrow-left" size="18" />
                <span>Kembali</span>
            </a>
        </div>
    </section>

    <section class="im-card" style="max-width: 820px;">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="user" size="20" />
                    <span>Informasi Akun Pengguna</span>
                </h3>
                <p class="im-card-sub">Pastikan email belum terdaftar dan password minimal 8 karakter</p>
            </div>
        </div>

        <div class="im-card-body">
            @if ($errors->any())
                <div class="im-flash im-flash-error">
                    <span class="im-flash-icon">
                        <x-icon name="alert-circle" size="20" />
                    </span>
                    <div>
                        <strong>Akun belum dapat dibuat</strong>
                        <ul style="margin: 6px 0 0 18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="im-form-grid">
                    <div class="im-field im-field-full">
                        <label for="name" class="im-label">
                            Nama Lengkap <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="im-input"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap pengguna"
                            maxlength="255"
                            required
                        >
                        @error('name')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field im-field-full">
                        <label for="email" class="im-label">
                            Email Pengguna <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="im-input"
                            value="{{ old('email') }}"
                            placeholder="Contoh: petugas@inomitha.com"
                            maxlength="255"
                            required
                        >
                        @error('email')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                        <span class="im-help-text">Email harus unik dan digunakan untuk login ke InoMitha.</span>
                    </div>

                    <div class="im-field">
                        <label for="password" class="im-label">
                            Password <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="im-input"
                            placeholder="Minimal 8 karakter"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >
                        @error('password')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field">
                        <label for="password_confirmation" class="im-label">
                            Konfirmasi Password <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="im-input"
                            placeholder="Ulangi password"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >
                    </div>
                </div>

                <div class="im-form-actions">
                    <a href="{{ route('users.index') }}" class="im-btn im-btn-secondary">
                        Batal
                    </a>
                    <button type="submit" class="im-btn im-btn-primary">
                        <x-icon name="check" size="18" />
                        <span>Simpan Pengguna</span>
                    </button>
                </div>
            </form>
        </div>
    </section>

@endsection
