<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session; // Pastikan ini ada
use Subfission\Cas\Facades\Cas;
use App\Rules\RecaptchaV3;

class AuthController extends Controller
{
    // === LOGIN SSO ===
    public function loginSso(Request $request)
    {
        Cas::authenticate();
        $email = Cas::getCurrentUser();

        $user = User::where('email', $email)->first();

        if (!$user) {
            abort(403, 'Akun Anda belum terdaftar di sistem GAPURA.');
        }

        Auth::login($user);
        $request->session()->regenerate();
        // Ambil user yang baru saja login via SSO
        $loggedInUser = Auth::user();
        // Simpan ID unit ke session
        session(['active_unit_id' => $loggedInUser->unit_id]);

        // --> TAMBAHKAN BARIS INI
        session(['auth_method' => 'sso']);

        return redirect()->intended('/dashboard');
    }

    // === LOGOUT SSO ===
    public function logoutSso()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return Cas::logout(url('/'));
    }

    // === TAMPILKAN FORM LOGIN NON SSO ===
    public function showLoginNonsso()
    {
        return view('auth.login_nonsso');
    }

    // === PROSES LOGIN NON SSO (YANG DIUBAH) ===
    public function attemptLoginNonsso(Request $request)
    {
        // 1. Validasi Input + Recaptcha
        // Jika recaptcha gagal (bot), Laravel otomatis stop dan kembali ke halaman login membawa error.
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'g-recaptcha-response' => ['required', new RecaptchaV3], // <--- [TAMBAHAN 2] Pasang Rule disini
        ]);

        // 2. Ambil hanya email & password untuk proses Auth
        // Kita tidak memasukkan g-recaptcha-response ke Auth::attempt
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            $loggedInUser = Auth::user();
            session(['active_unit_id' => $loggedInUser->unit_id]);
            session(['auth_method' => 'non-sso']);

            return redirect()->intended('/dashboard');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password yang Anda masukkan salah.',
            ])
            ->onlyInput('email');
    }

    // === LOGOUT NON SSO ===
    public function logoutNonsso(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
