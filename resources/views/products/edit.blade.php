@extends('layouts.app')

@section('title', 'Edit Produk | InoMitha')
@section('page-title', 'Edit Produk')
@section('page-subtitle', 'Perbarui informasi dan stok aktual produk')

@section('content')

    <nav class="im-breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('products.index') }}">Produk</a>
        <span>/</span>
        <a href="{{ route('products.show', $product) }}">{{ $product->product_code }}</a>
        <span>/</span>
        <span>Edit</span>
    </nav>

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="pencil" size="16" />
                <span>{{ $product->product_code }}</span>
            </div>
            <h1 class="im-hero-title">Edit {{ $product->name }}</h1>
            <p class="im-hero-desc">
                Perbarui detail produk. Perubahan stok aktual akan tercatat otomatis
                pada Riwayat Persediaan.
            </p>
        </div>

        <div class="im-hero-summary">
            <span class="im-hero-summary-label">Stok Saat Ini</span>
            <span class="im-hero-summary-value">{{ number_format($product->stock, 0, ',', '.') }} unit</span>
            <span class="im-hero-summary-note">Minimum stok: {{ $product->minimum_stock }} unit</span>
        </div>
    </section>

    <section class="im-card" style="max-width: 920px;">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="package" size="20" />
                    <span>Perbarui Informasi Produk</span>
                </h3>
                <p class="im-card-sub">Sesuaikan data produk yang ingin diperbarui</p>
            </div>
            <a href="{{ route('products.index') }}" class="im-btn im-btn-secondary im-btn-sm">
                <x-icon name="arrow-left" size="16" />
                <span>Kembali</span>
            </a>
        </div>

        <div class="im-card-body">
            @if ($errors->any())
                <div class="im-flash im-flash-error">
                    <span class="im-flash-icon"><x-icon name="alert-circle" size="20" /></span>
                    <div>
                        <strong>Perubahan belum dapat disimpan</strong>
                        <p>Periksa kembali data pada kolom di bawah ini.</p>
                    </div>
                </div>
            @endif

            <form action="{{ route('products.update', $product) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="product_code" value="{{ $product->product_code }}">

                <div class="im-form-grid">
                    <div class="im-field">
                        <label class="im-label">Kode Produk</label>
                        <input
                            type="text"
                            class="im-input im-tabular"
                            value="{{ $product->product_code }}"
                            readonly
                            style="background: var(--im-surface-alt); color: var(--im-text-muted);"
                        >
                    </div>

                    <div class="im-field">
                        <label for="category_id" class="im-label">
                            Kategori <span class="im-label-req">*</span>
                        </label>
                        <select id="category_id" name="category_id" class="im-select" required>
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ (string) old('category_id', $product->category_id) === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field">
                        <label for="name" class="im-label">
                            Nama Produk <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="im-input"
                            value="{{ old('name', $product->name) }}"
                            maxlength="255"
                            required
                        >
                        @error('name')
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
                            value="{{ old('price', $product->price) }}"
                            min="0"
                            step="1"
                            required
                        >
                        @error('price')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field">
                        <label for="stock" class="im-label">
                            Stok Aktual <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="number"
                            id="stock"
                            name="stock"
                            class="im-input im-tabular"
                            value="{{ old('stock', $product->stock) }}"
                            min="0"
                            step="1"
                            required
                        >
                        <span class="im-help-text">Setiap perubahan stok akan dicatat pada Riwayat Persediaan.</span>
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
                            value="{{ old('minimum_stock', $product->minimum_stock) }}"
                            min="0"
                            step="1"
                            required
                        >
                        @error('minimum_stock')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field im-field-full">
                        <label for="is_active" class="im-label">
                            Status Produk <span class="im-label-req">*</span>
                        </label>
                        <select id="is_active" name="is_active" class="im-select" required>
                            <option value="1" {{ old('is_active', $product->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('is_active', $product->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('is_active')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="im-form-actions">
                    <a href="{{ route('products.index') }}" class="im-btn im-btn-secondary">Batal</a>
                    <button type="submit" class="im-btn im-btn-primary">
                        <x-icon name="check" size="18" />
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </section>

@endsection
