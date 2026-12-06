@extends('layouts.app')

@section('title', 'Tambah Pelanggan | InoMitha')
@section('page-title', 'Tambah Pelanggan')
@section('page-subtitle', 'Tambahkan data pelanggan baru ke sistem InoMitha')

@section('content')

    <nav class="im-breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('customers.index') }}">Pelanggan</a>
        <span>/</span>
        <span>Tambah Pelanggan</span>
    </nav>

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="users" size="16" />
                <span>Customer Relationship Management</span>
            </div>
            <h1 class="im-hero-title">Tambah Pelanggan Baru</h1>
            <p class="im-hero-desc">
                Lengkapi informasi pelanggan untuk menyimpan data baru ke CRM InoMitha.
                Kode pelanggan akan dibuat secara otomatis oleh sistem.
            </p>
        </div>
        <div class="im-hero-actions">
            <a href="{{ route('customers.index') }}" class="im-btn im-btn-hero-outline">
                <x-icon name="arrow-left" size="18" />
                <span>Kembali</span>
            </a>
        </div>
    </section>

    <section class="im-card" style="max-width: 900px;">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="user" size="20" />
                    <span>Informasi Pelanggan</span>
                </h3>
                <p class="im-card-sub">Masukkan identitas, kontak, dan status keanggotaan pelanggan</p>
            </div>
        </div>

        <div class="im-card-body">
            @if ($errors->any())
                <div class="im-flash im-flash-error">
                    <span class="im-flash-icon">
                        <x-icon name="alert-circle" size="20" />
                    </span>
                    <div>
                        <strong>Data belum dapat disimpan</strong>
                        <p>Periksa kembali kolom yang ditandai di bawah ini.</p>
                    </div>
                </div>
            @endif

            <form action="{{ route('customers.store') }}" method="POST">
                @csrf

                <div class="im-form-grid">
                    <div class="im-field">
                        <label for="name" class="im-label">
                            Nama Pelanggan <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="im-input"
                            value="{{ old('name') }}"
                            placeholder="Contoh: Alya Putri"
                            maxlength="255"
                            required
                        >
                        @error('name')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field">
                        <label for="phone" class="im-label">Nomor Telepon</label>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            class="im-input"
                            value="{{ old('phone') }}"
                            placeholder="Contoh: 081234567890"
                            maxlength="30"
                        >
                        @error('phone')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field">
                        <label for="email" class="im-label">Email Pelanggan</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="im-input"
                            value="{{ old('email') }}"
                            placeholder="Contoh: pelanggan@email.com"
                            maxlength="255"
                        >
                        @error('email')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field">
                        <label for="membership_status" class="im-label">
                            Status Keanggotaan <span class="im-label-req">*</span>
                        </label>
                        <select id="membership_status" name="membership_status" class="im-select" required>
                            <option value="non_member" {{ old('membership_status', 'non_member') === 'non_member' ? 'selected' : '' }}>
                                Non-Member
                            </option>
                            <option value="member" {{ old('membership_status') === 'member' ? 'selected' : '' }}>
                                Member
                            </option>
                        </select>
                        @error('membership_status')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field im-field-full">
                        <label for="address" class="im-label">Alamat Pelanggan</label>
                        <textarea
                            id="address"
                            name="address"
                            class="im-textarea"
                            placeholder="Masukkan alamat lengkap pelanggan..."
                            maxlength="1000"
                        >{{ old('address') }}</textarea>
                        @error('address')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="im-form-actions">
                    <a href="{{ route('customers.index') }}" class="im-btn im-btn-secondary">
                        Batal
                    </a>
                    <button type="submit" class="im-btn im-btn-primary">
                        <x-icon name="check" size="18" />
                        <span>Simpan Pelanggan</span>
                    </button>
                </div>
            </form>
        </div>
    </section>

@endsection
