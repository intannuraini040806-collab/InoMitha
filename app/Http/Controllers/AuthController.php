<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }

        return view('auth.login');
    }

    /**
     * Memproses login pengguna.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate(
            [
                'email' => ['required', 'email'],
                'password' => ['required'],
            ],
            [
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'password.required' => 'Password wajib diisi.',
            ]
        );

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            /** @var User|null $user */
            $user = Auth::user();

            // Catat aktivitas login pengguna yang memiliki role valid.
            if ($user && ($user->isAdmin() || $user->isKasir())) {
                ActivityLog::create([
                    'user_id' => $user->id,
                    'action' => 'login',
                    'description' => $user->name . ' berhasil login ke sistem InoMitha.',
                ]);
            }

            return $this->redirectByRole()
                ->with('success', 'Selamat datang di InoMitha!');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password yang dimasukkan salah.',
            ])
            ->onlyInput('email');
    }

    /**
     * Mengarahkan pengguna sesuai role.
     */
    private function redirectByRole()
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isKasir()) {
            return redirect()->route('kasir.dashboard');
        }

        Auth::logout();

        return redirect()
            ->route('login')
            ->withErrors([
                'email' => 'Role akun tidak dikenali. Hubungi Admin.',
            ]);
    }

    /**
     * Memproses logout pengguna.
     */
    public function logout(Request $request)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Catat aktivitas sebelum pengguna logout.
        if ($user) {
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'logout',
                'description' => $user->name . ' berhasil logout dari sistem InoMitha.',
            ]);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda berhasil keluar dari InoMitha.');
    }
}
