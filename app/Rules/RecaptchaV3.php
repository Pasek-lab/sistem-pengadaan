<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

class RecaptchaV3 implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Kirim request verifikasi ke Google
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => config('services.recaptcha.secret_key'),
            'response' => $value,
            'remoteip' => request()->ip(),
        ]);

        $body = $response->json();

        // Cek 1: Apakah request sukses diterima Google?
        if (!($body['success'] ?? false)) {
            $fail('Verifikasi keamanan gagal. Silakan coba lagi.');
            return;
        }

        // Cek 2: Cek Skor (0.0 s/d 1.0).
        // 0.5 adalah ambang batas standar. Di bawah itu kemungkinan BOT.
        if (($body['score'] ?? 0) < 0.5) {
            $fail('Aktivitas mencurigakan terdeteksi. Akses ditolak.');
        }
    }
}