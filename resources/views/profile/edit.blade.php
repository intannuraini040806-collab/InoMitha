@extends('layouts.app')

@section('title', 'Profil Saya | InoMitha')
@section('page-title', 'Profil Saya')
@section('page-subtitle', 'Kelola informasi akun dan keamanan profil Anda')

@section('content')

<style>
    .profile-page {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
    }

    .profile-header {
        display: flex;
        align-items: center;
        gap: 22px;
        padding: 28px;
        margin-bottom: 25px;
        background: linear-gradient(135deg, #8f4667, #bd6688);
        border-radius: 20px;
        color: #fff;
        box-shadow: 0 8px 25px rgba(143, 70, 103, 0.15);
    }

    .profile-avatar {
        width: 82px;
        height: 82px;
        min-width: 82px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        border: 3px solid rgba(255, 255, 255, 0.5);
        font-size: 32px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .profile-header-info h2 {
        margin: 0 0 8px;
        font-size: 24px;
        font-weight: 700;
        color: #fff;
    }

    .profile-header-info p {
        margin: 0 0 12px;
        color: rgba(255, 255, 255, 0.85);
        font-size: 14px;
    }

    .profile-role {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 25px;
        align-items: start;
    }

    .profile-card {
        background: #fff;
        border: 1px solid #f0e5eb;
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 5px 20px rgba(80, 40, 60, 0.04);
    }

    .profile-card-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 1px solid #f1e8ed;
    }

    .profile-card-icon {
        width: 46px;
        height: 46px;
        min-width: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #f9edf3;
        color: #8f4667;
        font-size: 21px;
    }

    .profile-card-header h3 {
        margin: 0 0 5px;
        color: #3d2933;
        font-size: 18px;
        font-weight: 700;
    }

    .profile-card-header p {
        margin: 0;
        color: #96838d;
        font-size: 13px;
        line-height: 1.5;
    }

    .profile-form-group {
        margin-bottom: 20px;
    }

    .profile-form-group label {
        display: block;
        margin-bottom: 9px;
        color: #5e4652;
        font-size: 13px;
        font-weight: 600;
    }

    .profile-form-group input {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #e8dce3;
        border-radius: 11px;
        background: #fff;
        color: #3d2933;
        font-size: 14px;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .profile-form-group input:focus {
        border-color: #8f4667;
        box-shadow: 0 0 0 3px rgba(143, 70, 103, 0.1);
    }

    .profile-form-group input::placeholder {
        color: #b9aab2;
    }

    .profile-form-group input[readonly] {
        background: #f9f6f8;
        color: #8f7d86;
        cursor: not-allowed;
    }

    .profile-form-hint {
        display: block;
        margin-top: 7px;
        color: #a08d97;
        font-size: 12px;
    }

    .profile-error {
        margin-top: 7px;
        color: #c0392b;
        font-size: 12px;
    }

    .profile-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 13px 20px;
        border: none;
        border-radius: 11px;
        background: #8f4667;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s, transform 0.2s;
    }

    .profile-button:hover {
        background: #65364d;
        transform: translateY(-1px);
    }

    .profile-button-secondary {
        background: #65364d;
    }

    .profile-button-secondary:hover {
        background: #4f293b;
    }

    .profile-security-note {
        display: flex;
        gap: 10px;
        margin-top: 20px;
        padding: 14px;
        border-radius: 11px;
        background: #fbf5f8;
        color: #8f4667;
        font-size: 12px;
        line-height: 1.6;
    }

    .profile-security-note span {
        flex-shrink: 0;
    }

    .profile-alert {
        padding: 15px 18px;
        margin-bottom: 22px;
        border-radius: 12px;
        font-size: 14px;
        line-height: 1.5;
    }

    .profile-alert-success {
        background: #edf8f0;
        border: 1px solid #ccebd4;
        color: #287a42;
    }

    .profile-alert-error {
        background: #fff1f0;
        border: 1px solid #f3cecb;
        color: #b83229;
    }

    @media (max-width: 900px) {
        .profile-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .profile-header {
            padding: 20px;
            gap: 15px;
        }

        .profile-avatar {
            width: 65px;
            height: 65px;
            min-width: 65px;
            font-size: 25px;
        }

        .profile-header-info h2 {
            font-size: 19px;
            word-break: break-word;
        }

        .profile-header-info p {
            font-size: 12px;
            word-break: break-word;
        }

        .profile-card {
            padding: 20px;
        }

        .profile-card-header h3 {
            font-size: 16px;
        }
    }
</style>

<div class="profile-page">

    {{-- INFORMASI PROFIL --}}
    <div class="profile-header">

        <div class="profile-avatar">
            {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
        </div>

        <div class="profile-header-info">
            <h2>{{ $user->name }}</h2>

            <p>{{ $user->email }}</p>

            <span class="profile-role">
                {{ $user->role === 'admin' ? 'Administrator' : 'Petugas / Kasir' }}
            </span>
        </div>

    </div>


    {{-- PESAN BERHASIL --}}
    @if (session('success'))
        <div class="profile-alert profile-alert-success">
            {{ session('success') }}
        </div>
    @endif


    {{-- PESAN ERROR --}}
    @if ($errors->any())
        <div class="profile-alert profile-alert-error">
            <strong>Periksa kembali data yang kamu masukkan:</strong>

            <ul style="margin: 8px 0 0 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <div class="profile-grid">

        {{-- FORM EDIT PROFIL --}}
        <div class="profile-card">

            <div class="profile-card-header">

                <div class="profile-card-icon">
                    <span>👤</span>
                </div>

                <div>
                    <h3>Informasi Profil</h3>
                    <p>Perbarui informasi akun kamu</p>
                </div>

            </div>


            <form action="{{ route('profile.update') }}" method="POST">

                @csrf
                @method('PUT')


                {{-- NAMA --}}
                <div class="profile-form-group">

                    <label for="name">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        placeholder="Masukkan nama lengkap"
                        maxlength="255"
                        required
                    >

                    @error('name')
                        <div class="profile-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- EMAIL --}}
                <div class="profile-form-group">

                    <label for="email">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        placeholder="Masukkan email"
                        maxlength="255"
                        required
                    >

                    @error('email')
                        <div class="profile-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- ROLE --}}
                <div class="profile-form-group">

                    <label for="role">
                        Role Akun
                    </label>

                    <input
                        type="text"
                        id="role"
                        value="{{ $user->role === 'admin' ? 'Administrator' : 'Petugas / Kasir' }}"
                        readonly
                    >

                    <span class="profile-form-hint">
                        Role akun hanya dapat diubah oleh Administrator.
                    </span>

                </div>


                <button type="submit" class="profile-button">
                    <span>💾</span>
                    Simpan Perubahan Profil
                </button>

            </form>

        </div>



        {{-- FORM GANTI PASSWORD --}}
        <div class="profile-card">

            <div class="profile-card-header">

                <div class="profile-card-icon">
                    <span>🔒</span>
                </div>

                <div>
                    <h3>Ganti Password</h3>
                    <p>Perbarui password untuk keamanan akun</p>
                </div>

            </div>


            <form
                action="{{ route('profile.password.update') }}"
                method="POST"
            >

                @csrf
                @method('PUT')


                {{-- PASSWORD LAMA --}}
                <div class="profile-form-group">

                    <label for="current_password">
                        Password Lama
                    </label>

                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        placeholder="Masukkan password lama"
                        autocomplete="current-password"
                        required
                    >

                    @error('current_password')
                        <div class="profile-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- PASSWORD BARU --}}
                <div class="profile-form-group">

                    <label for="password">
                        Password Baru
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password baru"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >

                    <span class="profile-form-hint">
                        Password baru minimal 8 karakter.
                    </span>

                    @error('password')
                        <div class="profile-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- KONFIRMASI PASSWORD --}}
                <div class="profile-form-group">

                    <label for="password_confirmation">
                        Konfirmasi Password Baru
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="profile-button profile-button-secondary"
                >
                    <span>🔐</span>
                    Perbarui Password
                </button>

            </form>


            <div class="profile-security-note">
                <span>ℹ️</span>

                <div>
                    Gunakan password yang kuat dan jangan membagikan
                    password akun kepada orang lain.
                </div>
            </div>

        </div>

    </div>

</div>

@endsection
