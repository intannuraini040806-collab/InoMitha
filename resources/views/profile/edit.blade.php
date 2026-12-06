@extends('layouts.app')

@section('title', 'Profil Saya | InoMitha')
@section('page-title', 'Profil Saya')
@section('page-subtitle', 'Kelola informasi akun dan keamanan profil Anda')

@push('styles')
<style>
    .im-profile-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
    }

    .im-profile-hero-inner {
        display: flex;
        align-items: center;
        gap: 22px;
        flex-wrap: wrap;
    }

    .im-profile-avatar-lg {
        width: 84px;
        height: 84px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: 800;
        color: #ffffff;
        background: rgba(255, 255, 255, 0.18);
        border: 3px solid rgba(245, 213, 152, 0.7);
        flex-shrink: 0;
    }

    .im-security-note {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-top: 20px;
        padding: 16px;
        border-radius: 14px;
        border: 1px solid var(--im-info-border);
        background: var(--im-info-bg);
        color: var(--im-info);
        font-size: var(--im-fs-sm);
        line-height: 1.55;
    }

    @media (max-width: 960px) {
        .im-profile-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

    <section class="im-hero">
        <div class="im-hero-content im-profile-hero-inner">
            <div class="im-profile-avatar-lg">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <div class="im-hero-badge">
                    <x-icon name="shield-check" size="16" />
                    <span>{{ $user->role === 'admin' ? 'Administrator' : 'Petugas / Kasir' }}</span>
                </div>
                <h1 class="im-hero-title">{{ $user->name }}</h1>
                <p class="im-hero-desc">{{ $user->email }}</p>
            </div>
        </div>
    </section>

    @if ($errors->any())
        <div class="im-flash im-flash-error">
            <span class="im-flash-icon">
                <x-icon name="alert-circle" size="20" />
            </span>
            <div>
                <strong>Periksa kembali data yang dimasukkan</strong>
                <ul style="margin: 6px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="im-profile-grid">

        {{-- FORM EDIT PROFIL --}}
        <section class="im-card" style="margin-bottom: 0;">
            <div class="im-card-header">
                <div>
                    <h3 class="im-card-title">
                        <x-icon name="user" size="20" />
                        <span>Informasi Profil</span>
                    </h3>
                    <p class="im-card-sub">Perbarui nama dan alamat email akun Anda</p>
                </div>
            </div>

            <div class="im-card-body">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="im-field" style="margin-bottom: 18px;">
                        <label for="name" class="im-label">
                            Nama Lengkap <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="im-input"
                            value="{{ old('name', $user->name) }}"
                            placeholder="Masukkan nama lengkap"
                            maxlength="255"
                            required
                        >
                        @error('name')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field" style="margin-bottom: 18px;">
                        <label for="email" class="im-label">
                            Alamat Email <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="im-input"
                            value="{{ old('email', $user->email) }}"
                            placeholder="Masukkan email"
                            maxlength="255"
                            required
                        >
                        @error('email')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field" style="margin-bottom: 24px;">
                        <label for="role" class="im-label">Role Akun</label>
                        <input
                            type="text"
                            id="role"
                            class="im-input"
                            value="{{ $user->role === 'admin' ? 'Administrator' : 'Petugas / Kasir' }}"
                            readonly
                            style="background: var(--im-surface-alt); color: var(--im-text-muted);"
                        >
                        <span class="im-help-text">Role akun hanya dapat diubah oleh Administrator.</span>
                    </div>

                    <button type="submit" class="im-btn im-btn-primary" style="width: 100%;">
                        <x-icon name="check" size="18" />
                        <span>Simpan Perubahan Profil</span>
                    </button>
                </form>
            </div>
        </section>

        {{-- FORM GANTI PASSWORD --}}
        <section class="im-card" style="margin-bottom: 0;">
            <div class="im-card-header">
                <div>
                    <h3 class="im-card-title">
                        <x-icon name="lock" size="20" />
                        <span>Ganti Password</span>
                    </h3>
                    <p class="im-card-sub">Perbarui password untuk menjaga keamanan akun</p>
                </div>
            </div>

            <div class="im-card-body">
                <form action="{{ route('profile.password.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="im-field" style="margin-bottom: 18px;">
                        <label for="current_password" class="im-label">
                            Password Lama <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            class="im-input"
                            placeholder="Masukkan password lama"
                            autocomplete="current-password"
                            required
                        >
                        @error('current_password')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field" style="margin-bottom: 18px;">
                        <label for="password" class="im-label">
                            Password Baru <span class="im-label-req">*</span>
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
                        <span class="im-help-text">Password baru minimal 8 karakter.</span>
                        @error('password')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field" style="margin-bottom: 24px;">
                        <label for="password_confirmation" class="im-label">
                            Konfirmasi Password Baru <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="im-input"
                            placeholder="Ulangi password baru"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <button type="submit" class="im-btn im-btn-teal" style="width: 100%;">
                        <x-icon name="shield-check" size="18" />
                        <span>Perbarui Password</span>
                    </button>
                </form>

                <div class="im-security-note">
                    <x-icon name="info" size="20" />
                    <div>
                        Gunakan kombinasi huruf, angka, dan simbol yang kuat. Jangan membagikan password akun Anda kepada siapa pun.
                    </div>
                </div>
            </div>
        </section>

    </div>

@endsection
