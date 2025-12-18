<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login Non-SSO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
</head>

<body class="min-h-screen bg-slate-50 flex items-center justify-center p-6">

    <div class="w-full max-w-md rounded-2xl bg-white shadow-xl ring-1 ring-black/5 overflow-hidden">

        <div class="bg-[#2196f3] h-28 flex items-center justify-center">
            <div class="text-center">
                <div class="mx-auto mb-1 h-12 w-12 grid place-items-center overflow-hidden rounded-full bg-white/90 shadow">
                    <img src="{{ asset('images/logo.png') }}" class="h-8 w-8 object-contain" alt="Logo">
                </div>
                <div class="tracking-widest text-white/90 text-[13px] font-semibold">
                    <h1>LOGIN NON-SSO</h1>
                    <h2>Ganesha Pengadaan untuk Barang dan Jasa</h2>
                </div>
            </div>
        </div>

        <div class="bg-blue-50 text-center text-[13px] text-slate-700 px-4 py-2 border-b border-blue-100">
            Masukkan email dan password Anda.
        </div>

        <form id="loginForm" method="POST" action="{{ route('login.attempt') }}" class="px-5 sm:px-6 pt-5 pb-6 space-y-5">
            @csrf

            <input type="hidden" name="g-recaptcha-response" id="recaptchaToken">

            @if ($errors->any())
            <div class="rounded-lg bg-rose-50 border border-rose-200 text-rose-700 p-3 text-sm">
                {{ $errors->first() }}
            </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <div class="group flex items-center gap-3 rounded-lg bg-white ring-1 ring-slate-200 px-3 py-2 focus-within:ring-2 focus-within:ring-blue-400 transition">
                    <i class="bi bi-person text-slate-400 text-lg group-focus-within:text-blue-500 transition"></i>
                    <input name="email" type="email" value="{{ old('email') }}" placeholder="Email" class="peer w-full bg-transparent outline-none border-b-2 border-slate-200 focus:border-blue-500 pb-1 text-sm transition-colors" required />
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <div class="group flex items-center gap-3 rounded-lg bg-white ring-1 ring-slate-200 px-3 py-2 focus-within:ring-2 focus-within:ring-blue-400 transition">
                    <i class="bi bi-lock text-slate-400 text-lg group-focus-within:text-blue-500 transition"></i>
                    <input id="password" name="password" type="password" placeholder="Password" class="peer w-full bg-transparent outline-none border-b-2 border-slate-200 focus:border-blue-500 pb-1 text-sm transition-colors" required />
                    <button type="button" id="toggleBtn" class="text-slate-400 hover:text-blue-600 transition" aria-label="Toggle password">
                        <i id="toggleIcon" class="bi bi-eye"></i>
                    </button>
                </div>

                <button type="submit" class="mt-5 w-full rounded-lg px-4 py-3 text-white font-semibold tracking-wide bg-[#2196f3] hover:brightness-95 active:scale-[.99] shadow-[inset_0_1px_0_rgba(255,255,255,.25),0_8px_20px_-6px_rgba(37,99,235,.35)]">
                    LOGIN
                </button>

                <div class="text-center text-sm mt-3">
                    Belum punya akun?
                    <a href="#" data-bs-toggle="modal" data-bs-target="#modalDaftar" class="text-[#0aa2c0] hover:underline">Daftar</a>
                </div>
            </div>
        </form>
    </div>

    <div class="modal fade" id="modalDaftar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg border-0 rounded-2xl">
                <div class="modal-header bg-[#2196f3] text-white rounded-top-2xl">
                    <div class="d-flex align-items-center gap-2">
                         <i class="bi bi-info-circle-fill fs-5"></i>
                         <h5 class="modal-title mb-0">Informasi Pendaftaran</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                 </div>
 
                 <div class="modal-body text-center p-4">
                     <p class="mb-3">
                         Untuk melakukan pendaftaran akun <strong>GAPURA</strong>, silakan menghubungi
                         <br><span class="fw-semibold">UPA TIK Undiksha</span>.
                     </p>
 
                     <div class="p-3 border rounded bg-light">
                         <i class="bi bi-whatsapp text-success me-2"></i>
                         <a href="https://wa.me/6287730060048" target="_blank" class="fw-semibold text-decoration-none text-dark">
                             +62 877-3006-0048
                         </a>
                     </div>
 
                     <p class="mt-3 text-muted" style="font-size: 0.9rem;">
                         Silakan hubungi nomor di atas untuk informasi lebih lanjut.
                     </p>
                 </div>
 
                 <div class="modal-footer">
                     <button type="button" class="w-100 rounded-lg px-4 py-2 bg-[#2196f3] text-white hover:brightness-95 focus:outline-none focus:ring-2 focus:ring-blue-400" data-bs-dismiss="modal">
                         Tutup
                     </button>
                 </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle Password Logic (Kode Kakak)
        document.getElementById('toggleBtn').addEventListener('click', function() {
            const input = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });

        // [TAMBAHAN BARU 3] Logic Recaptcha v3
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault(); // Mencegah form submit langsung
            
            // Eksekusi reCAPTCHA
            grecaptcha.ready(function() {
                // Pastikan site_key dirender di sini oleh Blade
                grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', {action: 'login'})
                .then(function(token) {
                    // 1. Masukkan token ke input hidden
                    document.getElementById('recaptchaToken').value = token;
                    
                    // 2. Submit form secara manual setelah token didapat
                    document.getElementById('loginForm').submit();
                });
            });
        });
    </script>
</body>

</html>