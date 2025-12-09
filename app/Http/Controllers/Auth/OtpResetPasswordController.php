<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;

class OtpResetPasswordController extends Controller
{
    // Form input email
    public function showEmailForm()
    {
        return view('auth.passwords.email_otp');
    }

    // Kirim OTP ke email
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Email tidak ditemukan!');
        }

        // Generate OTP 6 digit
        $otp = rand(100000, 999999);

        $user->otp = $otp;
        $user->otp_expired_at = now()->addMinutes(5); // Expire 5 menit
        $user->save();

        // Kirim email
        Mail::raw("Kode OTP reset password Anda adalah: $otp (berlaku 5 menit)", function($message) use ($user) {
            $message->to($user->email)
                ->subject('Kode OTP Reset Password');
        });

        // Simpan email di session untuk tahap berikutnya
        session(['reset_email' => $user->email]);

        return redirect()->route('password.otp.verify')
            ->with('success', 'OTP telah dikirim ke email Anda!');
    }

    // Form verifikasi OTP
    public function showOtpForm()
    {
        return view('auth.passwords.verify_otp');
    }

    // Verifikasi OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric'
        ]);

        $user = User::where('email', session('reset_email'))->first();

        if (!$user || !$user->otp) {
            return back()->with('error', 'OTP tidak valid!');
        }

        if ($user->otp != $request->otp) {
            return back()->with('error', 'Kode OTP salah!');
        }

        if (now()->gt($user->otp_expired_at)) {
            return back()->with('error', 'OTP telah kedaluwarsa!');
        }

        // OTP valid → Lanjut ke reset password
        return redirect()->route('password.reset.form');
    }

    // Form reset password baru
    public function showResetForm()
    {
        return view('auth.passwords.reset_otp');
    }

    // Simpan password baru
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed'
        ]);

        $user = User::where('email', session('reset_email'))->first();

        $user->password = Hash::make($request->password);
        $user->otp = null;
        $user->otp_expired_at = null;
        $user->save();

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset! Silakan login.');
    }
}
