@extends('layouts.app')

@section('title', 'Edit Kategori | InoMitha')
@section('page-title', 'Edit Kategori')
@section('page-subtitle', 'Perbarui informasi kategori produk')

@section('content')

    <nav class="im-breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('categories.index') }}">Produk &amp; Kategori</a>
        <span>/</span>
        <a href="{{ route('categories.show', $category) }}">{{ $category->name }}</a>
        <span>/</span>
        <span>Edit</span>
    </nav>

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="pencil" size="16" />
                <span>Product Management</span>
            </div>
            <h1 class="im-hero-title">Edit Kategori Produk</h1>
            <p class="im-hero-desc">
                Perbarui nama dan deskripsi kategori {{ $category->name }} agar katalog produk tetap rapi.
            </p>
        </div>
        <div class="im-hero-actions">
            <a href="{{ route('categories.index') }}" class="im-btn im-btn-hero-outline">
                <x-icon name="arrow-left" size="18" />
                <span>Kembali</span>
            </a>
        </div>
    </section>

    <section class="im-card" style="max-width: 820px;">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="tags" size="20" />
                    <span>Perbarui Informasi Kategori</span>
                </h3>
                <p class="im-card-sub">CATEGORY #{{ str_pad($category->id, 3, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>

        <div class="im-card-body">
            @if ($errors->any())
                <div class="im-flash im-flash-error">
                    <span class="im-flash-icon"><x-icon name="alert-circle" size="20" /></span>
                    <div>
                        <strong>Perubahan belum dapat disimpan</strong>
                        <p>Periksa kembali data kategori di bawah ini.</p>
                    </div>
                </div>
            @endif

            <form action="{{ route('categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="im-form-grid">
                    <div class="im-field im-field-full">
                        <label for="name" class="im-label">
                            Nama Kategori <span class="im-label-req">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="im-input"
                            value="{{ old('name', $category->name) }}"
                            placeholder="Masukkan nama kategori"
                            maxlength="255"
                            required
                        >
                        @error('name')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="im-field im-field-full">
                        <label for="description" class="im-label">Deskripsi Kategori</label>
                        <textarea
                            id="description"
                            name="description"
                            class="im-textarea"
                            placeholder="Tuliskan deskripsi kategori..."
                            maxlength="1000"
                        >{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <div class="im-error-text">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="im-form-actions">
                    <a href="{{ route('categories.index') }}" class="im-btn im-btn-secondary">Batal</a>
                    <button type="submit" class="im-btn im-btn-primary">
                        <x-icon name="check" size="18" />
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </section>

@endsection
