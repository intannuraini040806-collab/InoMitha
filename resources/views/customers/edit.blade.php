@extends('layouts.app')

@section('title', 'Edit Pelanggan | InoMitha')
@section('page-title', 'Edit Pelanggan')
@section('page-subtitle', 'Perbarui informasi pelanggan IntanMitha Collection')

@push('styles')
<style>
    .customer-edit-page {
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

    .edit-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        min-height: 170px;
        margin-bottom: 22px;
        padding: 30px 34px;
        border-radius: 22px;
        color: #fff;
        background:
            radial-gradient(circle at 88% 15%, rgba(255,255,255,.15), transparent 25%),
            linear-gradient(135deg, #5b3348 0%, #82405e 52%, #b45d80 100%);
        box-shadow: 0 16px 40px rgba(89,48,68,.15);
    }

    .edit-hero::before {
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

    .edit-hero h1 {
        margin-bottom: 9px;
        font-size: 25px;
        line-height: 1.3;
    }

    .edit-hero p {
        color: #f4e5eb;
        font-size: 11px;
        line-height: 1.8;
    }

    .hero-icon {
        position: relative;
        z-index: 2;
        width: 85px;
        height: 85px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 24px;
        background: rgba(255,255,255,.09);
        font-size: 34px;
    }

    .edit-layout {
        display: grid;
        grid-template-columns: minmax(0,1.65fr) minmax(260px,.7fr);
        gap: 20px;
        align-items: start;
    }

    .edit-card,
    .side-card {
        overflow: hidden;
        border: 1px solid #eee2e7;
        border-radius: 19px;
        background: #fff;
        box-shadow: 0 9px 30px rgba(80,46,62,.05);
    }

    .edit-card-header {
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

    .edit-card-header h3 {
        margin-bottom: 4px;
        color: #593749;
        font-size: 14px;
    }

    .edit-card-header p {
        color: #a18b96;
        font-size: 10px;
    }

    .edit-card-body {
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

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 18px;
    }

    .form-group {
        min-width: 0;
    }

    .form-group.full {
        grid-column: 1 / -1;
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

    .optional {
        margin-left: 5px;
        color: #b09ca5;
        font-size: 8px;
        font-weight: 500;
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

    select.form-control-custom {
        padding-left: 13px;
        cursor: pointer;
    }

    textarea.form-control-custom {
        min-height: 110px;
        padding: 13px;
        line-height: 1.7;
        resize: vertical;
    }

    .field-help {
        display: block;
        margin-top: 6px;
        color: #a6929c;
        font-size: 8px;
        line-height: 1.5;
    }

    .error-message {
        margin-top: 6px;
        color: #b54d63;
        font-size: 9px;
        font-weight: 600;
    }

    .form-divider {
        height: 1px;
        margin: 25px 0;
        background: #f1e7eb;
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

    .side-card-header {
        padding: 20px;
        color: #fff;
        background: linear-gradient(135deg,#6a394f,#914866);
    }

    .side-card-header h3 {
        margin-bottom: 6px;
        font-size: 13px;
    }

    .side-card-header p {
        color: #ead6df;
        font-size: 9px;
        line-height: 1.6;
    }

    .side-card-body {
        padding: 20px;
    }

    .side-info-item {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding-bottom: 16px;
        margin-bottom: 16px;
        border-bottom: 1px solid #f2e8ec;
    }

    .side-info-item:last-child {
        padding-bottom: 0;
        margin-bottom: 0;
        border-bottom: none;
    }

    .side-info-icon {
        width: 29px;
        height: 29px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        color: #8f4667;
        background: #f8e9ef;
        font-size: 11px;
    }

    .side-info-item h4 {
        margin-bottom: 4px;
        color: #674555;
        font-size: 10px;
    }

    .side-info-item p {
        color: #9e8993;
        font-size: 9px;
        line-height: 1.6;
    }

    .customer-code-box {
        margin-top: 18px;
        padding: 16px;
        border: 1px dashed #dfcbd4;
        border-radius: 13px;
        background: #fdf8fa;
    }

    .customer-code-box span {
        display: block;
        margin-bottom: 7px;
        color: #9d8490;
        font-size: 8px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .customer-code-box strong {
        color: #754058;
        font-size: 14px;
        letter-spacing: 1px;
    }

    .notice-box {
        margin-top: 17px;
        padding: 14px;
        border: 1px solid #f0e1e7;
        border-radius: 11px;
        color: #8b6678;
        background: #fcf7f9;
        font-size: 9px;
        line-height: 1.7;
    }

    @media (max-width: 950px) {
        .edit-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 650px) {
        .edit-hero {
            padding: 26px 22px;
        }

        .hero-icon {
            display: none;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }

        .edit-card-body {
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
<div class="customer-edit-page">

    <div class="breadcrumb-custom">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span class="breadcrumb-separator">/</span>
        <a href="{{ route('customers.index') }}">Pelanggan</a>
        <span class="breadcrumb-separator">/</span>
        <span>Edit Pelanggan</span>
    </div>

    <section class="edit-hero">
        <div class="hero-copy">
            <div class="hero-label">
                <span class="hero-dot"></span>
                Customer Relationship Management
            </div>

            <h1>Edit Informasi Pelanggan</h1>

            <p>
                Perbarui informasi pelanggan dan status keanggotaannya.
                Perubahan ini akan tersimpan pada data CRM InoMitha.
            </p>
        </div>

        <div class="hero-icon">✎</div>
    </section>

    <div class="edit-layout">

        <section class="edit-card">

            <div class="edit-card-header">
                <div class="header-icon">✎</div>

                <div>
                    <h3>Perbarui Data Pelanggan</h3>
                    <p>Pastikan informasi yang dimasukkan sudah benar.</p>
                </div>
            </div>

            <form action="{{ route('customers.update', $customer) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="edit-card-body">

                    @if ($errors->any())
                        <div class="validation-alert">
                            <div class="validation-alert-icon">!</div>

                            <div>
                                <h4>Data belum dapat diperbarui</h4>
                                <p>
                                    Periksa kembali kolom yang ditandai
                                    dan pastikan informasi yang dimasukkan benar.
                                </p>
                            </div>
                        </div>
                    @endif

                    <div class="form-section-title">
                        <span class="section-number">01</span>
                        Identitas Pelanggan
                    </div>

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="customer_code" class="form-label">
                                Kode Pelanggan
                                <span class="required">*</span>
                            </label>

                            <div class="input-wrapper">
                                <span class="input-icon">#</span>

                                <input
                                    type="text"
                                    name="customer_code"
                                    id="customer_code"
                                    value="{{ old('customer_code', $customer->customer_code) }}"
                                    class="form-control-custom @error('customer_code') is-invalid @enderror"
                                    placeholder="Kode pelanggan"
                                    maxlength="255"
                                    required
                                >
                            </div>

                            @error('customer_code')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="name" class="form-label">
                                Nama Pelanggan
                                <span class="required">*</span>
                            </label>

                            <div class="input-wrapper">
                                <span class="input-icon">♙</span>

                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    value="{{ old('name', $customer->name) }}"
                                    class="form-control-custom @error('name') is-invalid @enderror"
                                    placeholder="Nama lengkap pelanggan"
                                    maxlength="255"
                                    required
                                >
                            </div>

                            @error('name')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="form-divider"></div>

                    <div class="form-section-title">
                        <span class="section-number">02</span>
                        Informasi Kontak
                    </div>

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="phone" class="form-label">
                                Nomor Telepon
                                <span class="optional">Opsional</span>
                            </label>

                            <div class="input-wrapper">
                                <span class="input-icon">☎</span>

                                <input
                                    type="text"
                                    name="phone"
                                    id="phone"
                                    value="{{ old('phone', $customer->phone) }}"
                                    class="form-control-custom @error('phone') is-invalid @enderror"
                                    placeholder="Contoh: 081234567890"
                                    maxlength="30"
                                >
                            </div>

                            @error('phone')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">
                                Email
                                <span class="optional">Opsional</span>
                            </label>

                            <div class="input-wrapper">
                                <span class="input-icon">@</span>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    value="{{ old('email', $customer->email) }}"
                                    class="form-control-custom @error('email') is-invalid @enderror"
                                    placeholder="pelanggan@email.com"
                                    maxlength="255"
                                >
                            </div>

                            @error('email')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group full">
                            <label for="address" class="form-label">
                                Alamat Pelanggan
                                <span class="optional">Opsional</span>
                            </label>

                            <textarea
                                name="address"
                                id="address"
                                class="form-control-custom @error('address') is-invalid @enderror"
                                placeholder="Masukkan alamat pelanggan..."
                                maxlength="1000"
                            >{{ old('address', $customer->address) }}</textarea>

                            @error('address')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="form-divider"></div>

                    <div class="form-section-title">
                        <span class="section-number">03</span>
                        Status Keanggotaan
                    </div>

                    <div class="form-grid">

                        <div class="form-group full">
                            <label for="membership_status" class="form-label">
                                Status Pelanggan
                                <span class="required">*</span>
                            </label>

                            <select
                                name="membership_status"
                                id="membership_status"
                                class="form-control-custom @error('membership_status') is-invalid @enderror"
                                required
                            >
                                <option value="non_member"
                                    {{ old('membership_status', $customer->membership_status ?? 'non_member') === 'non_member' ? 'selected' : '' }}>
                                    Non-Member
                                </option>

                                <option value="member"
                                    {{ old('membership_status', $customer->membership_status ?? 'non_member') === 'member' ? 'selected' : '' }}>
                                    Member
                                </option>
                            </select>

                            @error('membership_status')
                                <div class="error-message">{{ $message }}</div>
                            @enderror

                            <small class="field-help">
                                Pilih Member jika pelanggan sudah terdaftar sebagai anggota.
                                Jika belum, pilih Non-Member.
                            </small>
                        </div>

                    </div>

                </div>

                <div class="form-actions">
                    <a href="{{ route('customers.index') }}" class="btn-cancel">
                        ← Kembali
                    </a>

                    <button type="submit" class="btn-save">
                        ✓ Simpan Perubahan
                    </button>
                </div>

            </form>
        </section>

        <aside>

            <section class="side-card">

                <div class="side-card-header">
                    <h3>Informasi Pelanggan</h3>
                    <p>
                        Periksa kembali informasi sebelum menyimpan perubahan.
                    </p>
                </div>

                <div class="side-card-body">

                    <div class="side-info-item">
                        <div class="side-info-icon">#</div>

                        <div>
                            <h4>Kode Pelanggan</h4>
                            <p>
                                Setiap pelanggan memiliki kode unik
                                sebagai identitas dalam sistem CRM.
                            </p>
                        </div>
                    </div>

                    <div class="side-info-item">
                        <div class="side-info-icon">♙</div>

                        <div>
                            <h4>Data Kontak</h4>
                            <p>
                                Informasi kontak membantu Admin
                                mengenali dan menghubungi pelanggan.
                            </p>
                        </div>
                    </div>

                    <div class="side-info-item">
                        <div class="side-info-icon">✦</div>

                        <div>
                            <h4>Status Keanggotaan</h4>
                            <p>
                                Status Member dan Non-Member dapat
                                diperbarui sesuai kondisi pelanggan.
                            </p>
                        </div>
                    </div>

                    <div class="side-info-item">
                        <div class="side-info-icon">▤</div>

                        <div>
                            <h4>Riwayat Transaksi</h4>
                            <p>
                                Memperbarui data pelanggan tidak
                                menghapus riwayat transaksi yang sudah tersimpan.
                            </p>
                        </div>
                    </div>

                    <div class="customer-code-box">
                        <span>Kode Pelanggan Saat Ini</span>
                        <strong>{{ $customer->customer_code }}</strong>
                    </div>

                    <div class="notice-box">
                        <strong>Perhatian:</strong>
                        Perubahan data pelanggan akan disimpan setelah
                        tombol Simpan Perubahan ditekan.
                    </div>

                </div>
            </section>

        </aside>

    </div>
</div>
@endsection
