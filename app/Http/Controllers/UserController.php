<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->get();
        $totalUser = $users->count();

        return view('dashboard.users.index', compact('users', 'totalUser'));
    }

    public function create()
    {
        return view('dashboard.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|in:admin,petugas',
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email sudah digunakan oleh pengguna lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'role.required'     => 'Role wajib dipilih.',
            'role.in'           => 'Role yang dipilih tidak valid.',
        ]);

        try {
            User::create([
                'name'      => $validated['name'],
                'email'     => $validated['email'],
                'password'  => Hash::make($validated['password']),
                'role'      => $validated['role'],
                'is_active' => true,
            ]);

            return redirect()->route('users.index')
                ->with('success', 'Pengguna berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(User $user)
    {
        return redirect()->route('users.edit', $user);
    }

    public function edit(User $user)
    {
        return view('dashboard.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'role'     => 'required|in:admin,petugas',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email sudah digunakan oleh pengguna lain.',
            'password.min'      => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'role.required'     => 'Role wajib dipilih.',
            'role.in'           => 'Role yang dipilih tidak valid.',
        ]);

        $isActive = $request->boolean('is_active');

        // Penjagaan: admin aktif terakhir tidak boleh diturunkan role-nya
        // atau dinonaktifkan, agar selalu ada admin yang bisa mengelola sistem.
        if ($user->isAdmin() && $user->is_active
            && ($validated['role'] !== 'admin' || ! $isActive)
            && $this->jumlahAdminAktifLain($user) === 0) {
            return redirect()->back()
                ->with('error', 'Tidak dapat mengubah pengguna ini: ini adalah admin aktif terakhir. Buat atau aktifkan admin lain terlebih dahulu.')
                ->withInput();
        }

        try {
            $data = [
                'name'      => $validated['name'],
                'email'     => $validated['email'],
                'role'      => $validated['role'],
                'is_active' => $isActive,
            ];

            // Password hanya diganti bila field diisi; bila kosong, abaikan.
            if (! empty($validated['password'])) {
                $data['password'] = Hash::make($validated['password']);
            }

            $user->update($data);

            return redirect()->route('users.index')
                ->with('success', 'Pengguna berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(User $user)
    {
        // Penjagaan: pengguna tidak dapat menghapus akunnya sendiri.
        if ($user->id === auth()->id()) {
            return redirect()->back()
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // Penjagaan: admin aktif terakhir tidak boleh dihapus.
        if ($user->isAdmin() && $user->is_active && $this->jumlahAdminAktifLain($user) === 0) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus pengguna ini: ini adalah admin aktif terakhir. Buat atau aktifkan admin lain terlebih dahulu.');
        }

        try {
            $user->delete();

            return redirect()->route('users.index')
                ->with('success', 'Pengguna berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Hitung jumlah admin aktif selain pengguna yang diberikan.
     */
    private function jumlahAdminAktifLain(User $user): int
    {
        return User::where('role', 'admin')
            ->where('is_active', true)
            ->where('id', '!=', $user->id)
            ->count();
    }
}
