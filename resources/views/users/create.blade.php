@extends('layouts.app')

@section('title', 'Tambah Pengguna | InoMitha')
@section('page-title', 'Tambah Pengguna')
@section('page-subtitle', 'Tambahkan akun pengguna baru untuk sistem InoMitha')

@push('styles')
<style>
    .user-create-page {
        width: 100%;
        max-width: 1180px;
        margin: 0 auto;
    }

    .breadcrumb-custom {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        color: #9a8490;
        font-size: 10px;
    }

    .breadcrumb-custom a {
        color: #8f4667;
        font-weight: 600;
        text-decoration: none;
    }

    .breadcrumb-custom a:hover {
        color: #65364d;
    }

    .breadcrumb-separator {
        color: #c5b6bd;
    }

    .user-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        min-height: 175px;
        margin-bottom: 22px;
        padding: 31px 34px;
        border-radius: 22px;
        color: #fff;
        background:
            radial-gradient(circle at 88% 15%, rgba(255,255,255,.15), transparent 25%),
            linear-gradient(135deg, #5b3348 0%, #82405e 52%, #b45d80 100%);
        box-shadow: 0 16px 40px rgba(89,48,68,.15);
    }

    .user-hero::before {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        top: -120px;
        right: 105px;
        border: 30px solid rgba(255,255,255,.055);
        border-radius: 50%;
    }

    .hero-copy {
        position: relative;
        z-index: 2;
        max-width: 650px;
    }

    .hero-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 13px;
        padding: 7px 11px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 30px;
        background: rgba(255,255,255,.09);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .8px;
        text-transform: uppercase;
    }

    .hero-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #f7d4e1;
    }

    .user-hero h1 {
        margin-bottom: 9px;
        font-size: 26px;
        line-height: 1.3;
    }

    .user-hero p {
        color: #f4e5eb;
        font-size: 11px;
        line-height: 1.8;
    }

    .hero-icon {
        position: relative;
        z-index: 2;
        width: 88px;
        height: 88px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 25px;
        background: rgba(255,255,255,.09);
        font-size: 35px;
    }

    .user-layout {
        display: grid;
        grid-template-columns: minmax(0,1.65fr) minmax(260px,.7fr);
        gap: 20px;
        align-items: start;
    }

    .user-form-card,
    .information-card {
        overflow: hidden;
        border: 1px solid #eee2e7;
        border-radius: 19px;
        background: #fff;
        box-shadow: 0 9px 30px rgba(80,46,62,.05);
    }

    .card-header-custom {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 21px 23px;
        border-bottom: 1px solid #f2e8ec;
    }

    .header-icon {
        width: 41px;
        height: 41px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: #8f4667;
        background: #f8e9ef;
        font-size: 17px;
    }

    .card-header-custom h3 {
        margin-bottom: 4px;
        color: #593749;
        font-size: 14px;
    }

    .card-header-custom p {
        color: #a18b96;
        font-size: 10px;
    }

    .form-body {
        padding: 25px 23px;
    }

    .form-section-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 18px;
        color: #664253;
        font-size: 11px;
        font-weight: 700;
    }

    .section-number {
        width: 24px;
        height: 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        color: #fff;
        background: #8f4667;
        font-size: 9px;
    }

    .form-group {
        margin-bottom: 19px;
    }

    .form-label {
        display: block;
        margin-bottom: 7px;
        color: #684757;
        font-size: 10px;
        font-weight: 700;
    }

    .required {
        margin-left: 2px;
        color: #bd5c75;
    }

    .input-wrapper {
        position: relative;
    }

    .input-icon {
        position: absolute;
        top: 50%;
        left: 13px;
        color: #a78495;
        font-size: 13px;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .form-control-custom {
        width: 100%;
        min-height: 43px;
        padding: 0 13px 0 38px;
        border: 1px solid #e8dbe1;
        border-radius: 10px;
        outline: none;
        color: #604050;
        background: #fefcfd;
        font-size: 10px;
        transition: .2s;
    }

    .form-control-custom::placeholder {
        color: #b7a5ad;
    }

    .form-control-custom:focus {
        border-color: #c47c98;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(143,70,103,.07);
    }

    .form-control-custom.is-invalid {
        border-color: #d77b8d;
        background: #fffafb;
    }

    .field-help {
        display: block;
        margin-top: 6px;
        color: #a6929c;
        font-size: 8px;
        line-height: 1.6;
    }

    .error-message {
        margin-top: 6px;
        color: #b54d63;
        font-size: 9px;
        font-weight: 600;
    }

    .validation-alert {
        display: flex;
        gap: 12px;
        margin-bottom: 22px;
        padding: 14px 16px;
        border: 1px solid #f0d5dc;
        border-radius: 11px;
        color: #854455;
        background: #fff4f6;
    }

    .validation-alert-icon {
        width: 31px;
        height: 31px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        color: #a7495e;
        background: #f8dde4;
        font-size: 13px;
        font-weight: 700;
    }

    .validation-alert h4 {
        margin-bottom: 4px;
        font-size: 10px;
    }

    .validation-alert p {
        color: #a36877;
        font-size: 9px;
        line-height: 1.6;
    }

    .form-divider {
        height: 1px;
        margin: 25px 0;
        background: #f1e7eb;
    }

    .role-information {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px;
        border: 1px solid #ead8e1;
        border-radius: 11px;
        background: #fdf7fa;
    }

    .role-icon {
        width: 32px;
        height: 32px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        color: #8f4667;
        background: #f5e4eb;
        font-size: 14px;
    }

    .role-information h4 {
        margin-bottom: 5px;
        color: #704458;
        font-size: 10px;
    }

    .role-information p {
        color: #9e8993;
        font-size: 9px;
        line-height: 1.7;
    }

    .role-badge {
        display: inline-flex;
        align-items: center;
        margin-top: 8px;
        padding: 6px 11px;
        border-radius: 20px;
        color: #80506a;
        background: #f2e2e9;
        font-size: 9px;
        font-weight: 700;
    }

    .form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 9px;
        padding: 18px 23px;
        border-top: 1px solid #f1e7eb;
        background: #fefcfd;
    }

    .btn-cancel,
    .btn-save {
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 15px;
        border-radius: 9px;
        font-size: 10px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-cancel {
        border: 1px solid #e7d9df;
        color: #826978;
        background: #fff;
    }

    .btn-cancel:hover {
        color: #653d51;
        background: #faf4f7;
    }

    .btn-save {
        border: 1px solid #8f4667;
        color: #fff;
        background: linear-gradient(135deg,#8f4667,#a95476);
        box-shadow: 0 7px 17px rgba(143,70,103,.17);
    }

    .btn-save:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 21px rgba(143,70,103,.23);
    }

    .information-header {
        padding: 20px;
        color: #fff;
        background: linear-gradient(135deg,#6a394f,#914866);
    }

    .information-header-icon {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 13px;
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 11px;
        background: rgba(255,255,255,.10);
        font-size: 17px;
    }

    .information-header h3 {
        margin-bottom: 5px;
        font-size: 13px;
    }

    .information-header p {
        color: #ead6df;
        font-size: 9px;
        line-height: 1.7;
    }

    .information-body {
        padding: 20px;
    }

    .information-item {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding-bottom: 16px;
        margin-bottom: 16px;
        border-bottom: 1px solid #f2e8ec;
    }

    .information-item:last-child {
        padding-bottom: 0;
        margin-bottom: 0;
        border-bottom: none;
    }

    .information-number {
        width: 27px;
        height: 27px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        color: #8f4667;
        background: #f8e9ef;
        font-size: 9px;
        font-weight: 700;
    }

    .information-item h4 {
        margin-bottom: 4px;
        color: #674555;
        font-size: 10px;
    }

    .information-item p {
        color: #9e8993;
        font-size: 9px;
        line-height: 1.6;
    }

    .notice-box {
        margin-top: 18px;
        padding: 14px;
        border: 1px solid #f0e1e7;
        border-radius: 11px;
        color: #8b6678;
        background: #fcf7f9;
        font-size: 9px;
        line-height: 1.7;
    }

    @media (max-width: 950px) {
        .user-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 650px) {
        .user-hero {
            padding: 27px 23px;
        }

        .hero-icon {
            display: none;
        }

        .form-body {
            padding: 21px 18px;
        }

        .form-actions {
            align-items: stretch;
            flex-direction: column-reverse;
            padding: 17px 18px;
        }

        .btn-cancel,
        .btn-save {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="user-create-page">

    <div class="breadcrumb-custom">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span class="breadcrumb-separator">/</span>
        <a href="{{ route('users.index') }}">Manajemen Pengguna</a>
        <span class="breadcrumb-separator">/</span>
        <span>Tambah Pengguna</span>
    </div>

    <section class="user-hero">
        <div class="hero-copy">
            <div class="hero-label">
                <span class="hero-dot"></span>
                User Management
            </div>

            <h1>Tambah Pengguna Baru</h1>

            <p>
                Buat akun pengguna baru agar petugas Kasir dapat masuk
                dan menggunakan sistem InoMitha sesuai hak aksesnya.
            </p>
        </div>

        <div class="hero-icon">♙+</div>
    </section>

    <div class="user-layout">

        <section class="user-form-card">

            <div class="card-header-custom">
                <div class="header-icon">✦</div>

                <div>
                    <h3>Informasi Akun Pengguna</h3>
                    <p>Lengkapi informasi untuk membuat akun Kasir baru.</p>
                </div>
            </div>

            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="form-body">

                    @if ($errors->any())
                        <div class="validation-alert">
                            <div class="validation-alert-icon">!</div>

                            <div>
                                <h4>Akun belum dapat dibuat</h4>
                                <p>
                                    Periksa kembali data yang dimasukkan
                                    dan pastikan seluruh kolom wajib sudah benar.
                                </p>
                            </div>
                        </div>
                    @endif

                    <div class="form-section-title">
                        <span class="section-number">01</span>
                        Identitas Pengguna
                    </div>

                    <div class="form-group">
                        <label for="name" class="form-label">
                            Nama Lengkap
                            <span class="required">*</span>
                        </label>

                        <div class="input-wrapper">
                            <span class="input-icon">♙</span>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                class="form-control-custom @error('name') is-invalid @enderror"
                                placeholder="Masukkan nama lengkap pengguna"
                                maxlength="255"
                                autocomplete="name"
                                required
                            >
                        </div>

                        @error('name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                        <small class="field-help">
                            Masukkan nama lengkap petugas yang akan menggunakan sistem.
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">
                            Email Pengguna
                            <span class="required">*</span>
                        </label>

                        <div class="input-wrapper">
                            <span class="input-icon">@</span>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control-custom @error('email') is-invalid @enderror"
                                placeholder="Contoh: kasir@email.com"
                                maxlength="255"
                                autocomplete="email"
                                required
                            >
                        </div>

                        @error('email')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                        <small class="field-help">
                            Email harus unik dan digunakan untuk login ke InoMitha.
                        </small>
                    </div>

                    <div class="form-divider"></div>

                    <div class="form-section-title">
                        <span class="section-number">02</span>
                        Keamanan Akun
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">
                            Password
                            <span class="required">*</span>
                        </label>

                        <div class="input-wrapper">
                            <span class="input-icon">♙</span>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control-custom @error('password') is-invalid @enderror"
                                placeholder="Minimal 8 karakter"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >
                        </div>

                        @error('password')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                        <small class="field-help">
                            Gunakan password minimal 8 karakter.
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">
                            Konfirmasi Password
                            <span class="required">*</span>
                        </label>

                        <div class="input-wrapper">
                            <span class="input-icon">✓</span>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control-custom"
                                placeholder="Masukkan ulang password"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >
                        </div>

                        <small class="field-help">
                            Masukkan password yang sama untuk memastikan tidak ada kesalahan.
                        </small>
                    </div>

                    <div class="form-divider"></div>

                    <div class="form-section-title">
                        <span class="section-number">03</span>
                        Hak Akses Pengguna
                    </div>

                    <div class="role-information">
                        <div class="role-icon">♙</div>

                        <div>
                            <h4>Role Akun Otomatis</h4>

                            <p>
                                Setiap akun yang dibuat melalui halaman ini
                                otomatis mendapatkan hak akses Kasir.
                                Pengaturan ini menjaga agar pembuatan akun
                                Admin tetap berada di bawah kendali sistem.
                            </p>

                            <span class="role-badge">Kasir</span>
                        </div>
                    </div>

                </div>

                <div class="form-actions">
                    <a href="{{ route('users.index') }}" class="btn-cancel">
                        ← Kembali
                    </a>

                    <button type="submit" class="btn-save">
                        ✓ Simpan Pengguna
                    </button>
                </div>

            </form>
        </section>

        <aside>
            <section class="information-card">

                <div class="information-header">
                    <div class="information-header-icon">✦</div>

                    <h3>Manajemen Pengguna</h3>

                    <p>
                        Kelola akun pengguna yang dapat mengakses
                        sistem InoMitha sesuai perannya.
                    </p>
                </div>

                <div class="information-body">

                    <div class="information-item">
                        <div class="information-number">01</div>

                        <div>
                            <h4>Data Pengguna</h4>
                            <p>
                                Nama dan email digunakan untuk mengenali
                                pengguna yang terdaftar di dalam sistem.
                            </p>
                        </div>
                    </div>

                    <div class="information-item">
                        <div class="information-number">02</div>

                        <div>
                            <h4>Keamanan Password</h4>
                            <p>
                                Password harus minimal 8 karakter
                                dan dikonfirmasi sebelum akun dibuat.
                            </p>
                        </div>
                    </div>

                    <div class="information-item">
                        <div class="information-number">03</div>

                        <div>
                            <h4>Akses Kasir</h4>
                            <p>
                                Akun baru otomatis menjadi Kasir.
                                Kasir memiliki akses sesuai tugas operasionalnya.
                            </p>
                        </div>
                    </div>

                    <div class="information-item">
                        <div class="information-number">04</div>

                        <div>
                            <h4>Pengelolaan Admin</h4>
                            <p>
                                Pengaturan akun dan hak akses dilakukan
                                melalui halaman Manajemen Pengguna.
                            </p>
                        </div>
                    </div>

                    <div class="notice-box">
                        <strong>Informasi:</strong>
                        Email yang sudah digunakan oleh akun lain
                        tidak dapat didaftarkan kembali.
                    </div>

                </div>
            </section>
        </aside>

    </div>
</div>
@endsection
