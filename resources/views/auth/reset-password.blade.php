<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <title>Reset Password — KANTIN E-Canteen</title>
</head>
<body class="min-h-screen bg-[#FCFCFC] font-['Inter'] antialiased flex items-center justify-center p-4 md:p-6 relative overflow-hidden" style="background-image: radial-gradient(#e5e5e5 0.5px, transparent 0.5px); background-size: 24px 24px;">
    <div class="absolute top-[-20%] right-[-10%] w-[600px] h-[600px] rounded-full bg-gradient-to-br from-yellow-300/60 via-amber-200/40 to-transparent blur-3xl"></div>
    <div class="absolute bottom-[-15%] left-[-10%] w-[500px] h-[500px] rounded-full bg-gradient-to-tr from-orange-200/50 via-yellow-100/30 to-transparent blur-3xl"></div>

    <div class="w-full max-w-md relative z-10">
        <div class="bg-white border border-neutral-200 rounded-[2rem] shadow-2xl shadow-neutral-200/60 p-8 md:p-10">
            <div class="text-center mb-6">
                <a href="/" class="text-2xl font-semibold tracking-tighter text-neutral-950 italic inline-block no-underline">KANTIN<span class="text-yellow-400">.</span></a>
            </div>

            <div class="w-12 h-12 rounded-2xl bg-green-100 flex items-center justify-center mx-auto mb-4">
                <iconify-icon icon="solar:key-linear" style="font-size: 24px;" class="text-green-600"></iconify-icon>
            </div>

            <h1 class="text-lg font-semibold text-neutral-950 tracking-tight mb-1 text-center">Buat Password Baru</h1>
            <p class="text-xs text-neutral-400 text-center mb-6">Masukkan password baru untuk akun kamu.</p>

            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                <div class="mb-4 bg-neutral-50 border border-neutral-200 rounded-xl px-4 py-3">
                    <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-0.5">Email</span>
                    <span class="text-sm font-medium text-neutral-950">{{ $email }}</span>
                </div>

                <div class="mb-5">
                    <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Password Baru</label>
                    <input type="password" name="password"
                        class="w-full px-5 py-3.5 rounded-2xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/20 transition-all placeholder:text-neutral-400"
                        placeholder="Minimal 8 karakter" required autofocus>
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                        class="w-full px-5 py-3.5 rounded-2xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/20 transition-all placeholder:text-neutral-400"
                        placeholder="Ulangi password baru" required>
                </div>

                <button type="submit" class="w-full bg-neutral-950 text-white py-3.5 rounded-xl font-semibold text-xs uppercase tracking-widest hover:bg-yellow-400 hover:text-neutral-950 transition-all shadow-lg shadow-neutral-200 flex items-center justify-center gap-2">
                    <iconify-icon icon="solar:check-circle-linear" style="font-size: 16px;"></iconify-icon> Reset Password
                </button>
            </form>

            <div class="mt-5 text-center">
                <a href="{{ route('login') }}" class="text-xs text-neutral-400 hover:text-neutral-950 transition-colors inline-flex items-center gap-1.5 no-underline">
                    <iconify-icon icon="solar:arrow-left-linear" style="font-size: 14px;"></iconify-icon> Kembali ke Login
                </a>
            </div>
        </div>
    </div>
</body>
</html>
