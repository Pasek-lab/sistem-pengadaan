<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="min-h-screen bg-slate-50 flex items-center justify-center p-6">

    <div class="w-full max-w-2xl rounded-2xl bg-white shadow-2xl ring-1 ring-black/5 overflow-hidden">
        <!-- Header oranye -> kuning -->
        <div class="bg-gradient-to-b from-[#FF9900] to-[#FFD34D] h-28 flex items-center justify-center">
            <div class="text-center">
                <div class="tracking-widest text-black/70 font-semibold">REGISTRASI</div>
            </div>
        </div>

        <div class="px-6 py-6">
            @if ($errors->any())
            <div class="mb-4 rounded-md bg-rose-50 border border-rose-200 text-rose-700 p-3 text-sm">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('register.attempt') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <div class="flex items-center gap-3 rounded-lg bg-white ring-1 ring-slate-200 px-3 py-2">
                        <i class="bi bi-person-badge text-slate-500 text-lg"></i>
                        <input
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Nama lengkap"
                            class="w-full bg-transparent outline-none border-b-2 border-gray-300 focus:border-[#ff3d68] pb-1 text-sm transition-colors"
                            required />
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <div class="flex items-center gap-3 rounded-lg bg-white ring-1 ring-slate-200 px-3 py-2">
                        <i class="bi bi-envelope text-slate-500 text-lg"></i>
                        <input
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="nama@domain.com"
                            class="w-full bg-transparent outline-none border-b-2 border-gray-300 focus:border-[#ff3d68] pb-1 text-sm transition-colors"
                            required />
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                        <div class="flex items-center gap-3 rounded-lg bg-white ring-1 ring-slate-200 px-3 py-2">
                            <i class="bi bi-lock text-slate-500 text-lg"></i>
                            <input
                                name="password"
                                type="password"
                                placeholder="Minimal 6 karakter"
                                class="w-full bg-transparent outline-none border-b-2 border-gray-300 focus:border-[#ff3d68] pb-1 text-sm transition-colors"
                                required />
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password</label>
                        <div class="flex items-center gap-3 rounded-lg bg-white ring-1 ring-slate-200 px-3 py-2">
                            <i class="bi bi-shield-lock text-slate-500 text-lg"></i>
                            <input
                                name="password_confirmation"
                                type="password"
                                placeholder="Ulangi password"
                                class="w-full bg-transparent outline-none border-b-2 border-gray-300 focus:border-[#ff3d68] pb-1 text-sm transition-colors"
                                required />
                        </div>
                    </div>
                </div>

                <button type="submit"
                    class="w-full rounded-lg px-4 py-3 text-white font-semibold tracking-wide
                       bg-gradient-to-r from-[#00B894] to-[#2ECC71] hover:brightness-95 active:scale-[.99]
                       shadow-[inset_0_1px_0_rgba(255,255,255,.25),0_8px_20px_-6px_rgba(0,0,0,.25)]">
                    Buat Akun
                </button>
            </form>

            <div class="my-5 flex items-center gap-3">
                <div class="h-px flex-1 bg-slate-200"></div>
                <span class="text-xs text-slate-500">atau</span>
                <div class="h-px flex-1 bg-slate-200"></div>
            </div>

            <!-- Daftar dengan Google -->
            <a href="{{ route('auth.google.redirect') }}"
                class="w-full inline-flex items-center justify-center gap-3 rounded-lg border border-slate-200 px-4 py-3 hover:bg-slate-50">
                <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" class="h-5 w-5" alt="G">
                <span class="font-medium">Daftar dengan Google</span>
            </a>

            <p class="text-center text-sm mt-4">
                Sudah punya akun?
                <a href="{{ route('auth.login_nonsso') }}" class="text-[#0aa2c0] hover:underline">Login</a>
            </p>
        </div>
    </div>

</body>

</html>