@extends('layouts.app')

@section('title', 'Tambah Produk | InoMitha')
@section('page-title', 'Tambah Produk')
@section('page-subtitle', 'Tambahkan produk baru ke katalog IntanMitha Collection')

@section('content')

    <nav class="im-breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('products.index') }}">Produk &amp; Kategori</a>
        <span>/</span>
        <span>Tambah Produk</span>
    </nav>

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="package" size="16" />
                <span>Product Management</span>
            </div>
            <h1 class="im-hero-title">Tambah Produk Baru</h1>
            <p class="im-hero-desc">
                Lengkapi informasi produk beserta kategori, harga, stok awal, batas minimum
                persediaan, dan status aktif.
            </p>
        </div>
        <div class="im-hero-actions">
            <a href="{{ route('products.index') }}" class="im-btn im-btn-hero-outline">
                <x-icon name="arrow-left" size="18" />
                <span>Kembali</span>
            </a>
        </div>
    </section>

    <section class="im-card" style="max-width: 920px;">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="package" size="20" />
                    <span>Informasi Produk</span>
                </h3>
                <p class="im-card-sub">Kode produk akan dibuat otomatis oleh sistem</p>
            </div>
        </div>

        <div class="im-card-body">
            @if ($errors->any())
                <div class="im-flash im-flash-error">
                    <span class="im-flash-icon"><x-icon name="alert-circle" size="20" /></span>
                    <div>
                        <strong>Produk belum dapat disimpan</strong>
                        <p>Periksa kembali kolom yang ditandai di bawah ini.</p>
                    </div>
                </div>
            @endif

            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                <div class="im-form-grid">
                    <div class="im-field">
                        <label for="name" class="im-label">
                            Nama Produk <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="im-input"
                            value="{{ old('name') }}"
                            placeholder="Contoh: Scrunchie Satin"
                            maxlength="255"
                            required
                            autofocus
                        >
                        @error('name')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field">
                        <label for="category_id" class="im-label">
                            Kategori <span class="im-label-req">*</span>
                        </label>
                        <select id="category_id" name="category_id" class="im-select" required>
                            <option value="">Pilih kategori produk</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field">
                        <label for="price" class="im-label">
                            Harga Produk (Rp) <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="number"
                            id="price"
                            name="price"
                            class="im-input im-tabular"
                            value="{{ old('price') }}"
                            placeholder="25000"
                            min="0"
                            step="1"
                            required
                        >
                        <span class="im-help-text">Masukkan harga dalam Rupiah tanpa titik atau koma.</span>
                        @error('price')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field">
                        <label for="is_active" class="im-label">
                            Status Produk <span class="im-label-req">*</span>
                        </label>
                        <select id="is_active" name="is_active" class="im-select" required>
                            <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Aktif (Siap Dijual)</option>
                            <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('is_active')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field">
                        <label for="stock" class="im-label">
                            Stok Awal <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="number"
                            id="stock"
                            name="stock"
                            class="im-input im-tabular"
                            value="{{ old('stock', 0) }}"
                            min="0"
                            step="1"
                            required
                        >
                        @error('stock')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field">
                        <label for="minimum_stock" class="im-label">
                            Minimum Stok <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="number"
                            id="minimum_stock"
                            name="minimum_stock"
                            class="im-input im-tabular"
                            value="{{ old('minimum_stock', 5) }}"
                            min="0"
                            step="1"
                            required
                        >
                        <span class="im-help-text">Batas peringatan stok menipis.</span>
                        @error('minimum_stock')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="im-form-actions">
                    <a href="{{ route('products.index') }}" class="im-btn im-btn-secondary">Batal</a>
                    <button type="submit" class="im-btn im-btn-primary">
                        <x-icon name="check" size="18" />
                        <span>Simpan Produk</span>
                    </button>
                </div>
            </form>
        </div>
    </section>

@endsection
