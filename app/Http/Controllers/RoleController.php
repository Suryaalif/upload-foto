<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class RoleController extends Controller
{
    /**
     * Menampilkan halaman semua user + pengaturan role
     */
    public function index()
    {
        // Hanya admin & super admin yang bisa buka halaman role
        if (!auth()->user()->isAdmin()) {
            return back()->with('error', 'Anda tidak punya akses ke manajemen role!');
        }

        $users = User::orderBy('name')->get();

        return view('roles.index', compact('users'));
    }

    /**
     * Update role user
     */
    public function update(Request $request, $id)
    {
        // Hanya admin & super admin yang bisa edit role
        if (!auth()->user()->isAdmin()) {
            return back()->with('error', 'Anda tidak punya akses mengubah role!');
        }

        // VALIDASI: sekarang role super_admin juga diperbolehkan
        $request->validate([
            'role' => 'required|in:super_admin,admin,user',
        ]);

        $user       = User::findOrFail($id);
        $user->role = $request->role;
        $user->save();

        return back()->with('success', 'Role user berhasil diperbarui!');
    }

    /**
     * 🔓 Membuka blokir akun setelah gagal login 5x
     */
    public function unlock($id)
    {
        $user = User::findOrFail($id);

        // SUPER ADMIN ONLY
        if (!auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'Hanya super admin yang boleh membuka blokir!');
        }

        $user->is_blocked = false;
        $user->failed_attempts = 0;
        $user->save();

        return back()->with('success', 'Akun berhasil dibuka kembali!');
    }
}
