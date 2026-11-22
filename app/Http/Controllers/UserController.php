<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Menampilkan daftar pengguna.
     */
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('users.index', compact('users'));
    }

    /**
     * Form tambah pengguna.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Menyimpan pengguna baru sebagai Kasir.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'kasir',
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun Kasir berhasil ditambahkan.');
    }

    /**
     * Detail pengguna.
     */
    public function show(User $user)
    {
        return redirect()->route('users.edit', $user);
    }

    /**
     * Form edit pengguna.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Memperbarui pengguna.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
            'role' => [
                'required',
                Rule::in(['admin', 'kasir']),
            ],
        ]);

        // Akun sendiri tidak boleh diubah menjadi Kasir.
        if (
            Auth::id() === $user->id &&
            $validated['role'] !== 'admin'
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Kamu tidak dapat mengubah role akun sendiri.',
                ]);
        }

        // Admin terakhir tidak boleh diturunkan menjadi Kasir.
        if (
            $user->role === 'admin' &&
            $validated['role'] !== 'admin' &&
            User::where('role', 'admin')->count() <= 1
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Admin terakhir tidak dapat diubah menjadi Kasir.',
                ]);
        }

        // Mencegah pembuatan Admin kedua.
        if (
            $user->role !== 'admin' &&
            $validated['role'] === 'admin' &&
            User::where('role', 'admin')->exists()
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Akun Admin sudah tersedia. Tidak dapat membuat Admin kedua.',
                ]);
        }

        // Password hanya diperbarui jika diisi.
        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus pengguna.
     */
    public function destroy(User $user)
    {
        // Akun sendiri tidak boleh dihapus.
        if (Auth::id() === $user->id) {
            return redirect()
                ->route('users.index')
                ->withErrors([
                    'user' => 'Kamu tidak dapat menghapus akun sendiri.',
                ]);
        }

        // Admin terakhir tidak boleh dihapus.
        if (
            $user->role === 'admin' &&
            User::where('role', 'admin')->count() <= 1
        ) {
            return redirect()
                ->route('users.index')
                ->withErrors([
                    'user' => 'Admin terakhir tidak dapat dihapus.',
                ]);
        }

        DB::transaction(function () use ($user) {
            $user->delete();
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
