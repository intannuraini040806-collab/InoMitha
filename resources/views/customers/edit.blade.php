@extends('layouts.app')

@section('title', 'Edit Pelanggan | InoMitha')
@section('page-title', 'Edit Pelanggan')
@section('page-subtitle', 'Perbarui informasi dan status keanggotaan pelanggan')

@section('content')

    <nav class="im-breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('customers.index') }}">Pelanggan</a>
        <span>/</span>
        <span>Edit Pelanggan</span>
    </nav>

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="pencil" size="16" />
                <span>Perbarui Data CRM</span>
            </div>
            <h1 class="im-hero-title">Edit Informasi Pelanggan</h1>
            <p class="im-hero-desc">
                Perbarui data kontak, alamat, dan status keanggotaan untuk {{ $customer->name }}.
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
                    <span>Form Edit: {{ $customer->name }}</span>
                </h3>
                <p class="im-card-sub">Pastikan informasi pelanggan sudah sesuai sebelum disimpan</p>
            </div>
        </div>

        <div class="im-card-body">
            @if ($errors->any())
                <div class="im-flash im-flash-error">
                    <span class="im-flash-icon">
                        <x-icon name="alert-circle" size="20" />
                    </span>
                    <div>
                        <strong>Data belum dapat diperbarui</strong>
                        <p>Periksa kembali kolom yang ditandai di bawah ini.</p>
                    </div>
                </div>
            @endif

            <form action="{{ route('customers.update', $customer) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="im-form-grid">
                    <div class="im-field">
                        <label for="customer_code" class="im-label">
                            Kode Pelanggan <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="text"
                            name="customer_code"
                            id="customer_code"
                            class="im-input"
                            value="{{ old('customer_code', $customer->customer_code) }}"
                            maxlength="255"
                            required
                        >
                        @error('customer_code')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field">
                        <label for="name" class="im-label">
                            Nama Pelanggan <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="im-input"
                            value="{{ old('name', $customer->name) }}"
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
                            name="phone"
                            id="phone"
                            class="im-input"
                            value="{{ old('phone', $customer->phone) }}"
                            maxlength="30"
                        >
                        @error('phone')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field">
                        <label for="email" class="im-label">Email</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="im-input"
                            value="{{ old('email', $customer->email) }}"
                            maxlength="255"
                        >
                        @error('email')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field im-field-full">
                        <label for="membership_status" class="im-label">
                            Status Pelanggan <span class="im-label-req">*</span>
                        </label>
                        <select name="membership_status" id="membership_status" class="im-select" required>
                            <option value="non_member" {{ old('membership_status', $customer->membership_status ?? 'non_member') === 'non_member' ? 'selected' : '' }}>
                                Non-Member
                            </option>
                            <option value="member" {{ old('membership_status', $customer->membership_status ?? 'non_member') === 'member' ? 'selected' : '' }}>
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
                            name="address"
                            id="address"
                            class="im-textarea"
                            maxlength="1000"
                        >{{ old('address', $customer->address) }}</textarea>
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
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </section>

@endsection
