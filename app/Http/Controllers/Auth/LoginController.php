<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    // Menampilkan form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Ambil user berdasarkan email
        $user = User::where('email', $request->email)->first();

        // Jika user ada & sudah diblokir
        if ($user && $user->is_blocked) {
            return back()->withErrors(['email' => 'Akun Anda diblokir karena terlalu banyak percobaan login.']);
        }

        // Coba login
        if (Auth::attempt($request->only('email', 'password'))) {

            // Reset percobaan gagal setelah login berhasil
            if ($user) {
                $user->failed_attempts = 0;
                $user->save();
            }

            return redirect()->intended('/photos');
        }

        // Jika gagal login → tambahkan failed_attempts
        if ($user) {

            // Tambah 1 percobaan salah
            $user->failed_attempts += 1;

            // Jika salah 5x → otomatis blokir
            if ($user->failed_attempts >= 5) {
                $user->is_blocked = true;
            }

            $user->save();
        }

        return back()->withErrors(['email' => 'Email atau password salah!']);
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Berhasil logout!');
    }
}
