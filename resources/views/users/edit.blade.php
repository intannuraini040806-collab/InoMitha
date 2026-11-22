@extends('layouts.app')

@section('title', 'Edit Pengguna | InoMitha')
@section('page-title', 'Edit Pengguna')
@section('page-subtitle', 'Perbarui informasi akun pengguna')

@section('content')

<style>
    .user-form-card {
        max-width: 750px;
        padding: 25px;
        background: #fff;
        border: 1px solid #eee3e8;
        border-radius: 14px;
        color: #4f3944;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #65364d;
        font-size: 11px;
        font-weight: 700;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #eee3e8;
        border-radius: 8px;
        outline: none;
        font-size: 12px;
        color: #4f3944;
        background: #fff;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #8f4667;
    }

    .form-note {
        display: block;
        margin-top: 6px;
        color: #947e89;
        font-size: 10px;
    }

    .form-error {
        margin-bottom: 15px;
        color: #a34b58;
        font-size: 11px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
    }

    .btn-save,
    .btn-back {
        padding: 11px 17px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-save {
        border: none;
        color: white;
        background: linear-gradient(135deg, #8f4667, #bd6688);
    }

    .btn-back {
        color: #65364d;
        background: #f7e8ee;
    }
</style>

<div class="user-form-card">

    @if ($errors->any())
        <div class="form-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Pengguna</label>
            <input
                type="text"
                name="name"
                value="{{ old('name', $user->name) }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email', $user->email) }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Role Pengguna</label>
            <select name="role" required>
                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                    Admin
                </option>
                <option value="kasir" {{ old('role', $user->role) === 'kasir' ? 'selected' : '' }}>
                    Kasir
                </option>
            </select>
        </div>

        <div class="form-group">
            <label>Password Baru</label>
            <input
                type="password"
                name="password"
                placeholder="Kosongkan jika tidak ingin mengubah password"
            >
            <span class="form-note">Minimal 8 karakter. Isi hanya jika ingin mengganti password.</span>
        </div>

        <div class="form-group">
            <label>Konfirmasi Password Baru</label>
            <input
                type="password"
                name="password_confirmation"
                placeholder="Ulangi password baru"
            >
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save">Simpan Perubahan</button>
            <a href="{{ route('users.index') }}" class="btn-back">Kembali</a>
        </div>
    </form>

</div>

@endsection