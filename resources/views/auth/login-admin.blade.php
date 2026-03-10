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
    <title>Login Admin — KANTIN E-Canteen</title>
</head>
<body class="min-h-screen bg-[#FCFCFC] font-['Inter'] antialiased flex items-center justify-center p-4 md:p-6 relative overflow-hidden" style="background-image: radial-gradient(#e5e5e5 0.5px, transparent 0.5px); background-size: 24px 24px;">
    <div class="absolute top-[-20%] right-[-10%] w-[600px] h-[600px] rounded-full bg-gradient-to-br from-yellow-300/60 via-yellow-200/40 to-transparent blur-3xl"></div>
    <div class="absolute bottom-[-20%] left-[-10%] w-[500px] h-[500px] rounded-full bg-gradient-to-tr from-yellow-200/50 via-yellow-100/30 to-transparent blur-3xl"></div>

    <div class="w-full max-w-4xl relative z-10">
        <div class="bg-white border border-neutral-200 rounded-[2rem] shadow-2xl shadow-neutral-200/60 grid grid-cols-1 md:grid-cols-2 overflow-hidden">
            {{-- Left Panel --}}
            <div class="bg-gradient-to-br from-neutral-900 via-neutral-950 to-neutral-950 p-8 md:p-10 flex flex-col justify-between relative overflow-hidden min-h-[200px] md:min-h-0">
                <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle, #000 1px, transparent 1px); background-size: 20px 20px;"></div>
                <div class="relative z-10">
                    <a href="/" class="text-2xl font-semibold tracking-tighter text-white italic inline-block no-underline">KANTIN<span class="text-yellow-400">.</span></a>
                </div>
                <div class="relative z-10">
                    <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center mb-4">
                        <iconify-icon icon="solar:shield-check-linear" style="font-size: 24px;" class="text-white"></iconify-icon>
                    </div>
                    <h2 class="text-2xl md:text-3xl font-semibold tracking-tight text-white leading-tight mb-2">Admin<br>Panel</h2>
                    <p class="text-sm text-white/60">Kelola sistem kantin, pengguna, stand, dan laporan global.</p>
                </div>
                <div class="relative z-10 hidden md:flex items-center gap-3 mt-6">
                    <div class="px-3 py-1.5 rounded-full bg-white/10 text-white text-[10px] font-bold uppercase tracking-widest">
                        Akses Terbatas
                    </div>
                </div>
            </div>

            {{-- Right Panel --}}
            <div class="p-8 md:p-10">
                <div class="mb-6">
                    <h1 class="text-lg font-semibold text-neutral-950 tracking-tight mb-1">Login Admin</h1>
                    <p class="text-xs text-neutral-400">Masuk dengan akun administrator</p>
                </div>

                @if($errors->any())
                    <div class="bg-red-50 border border-red-100 rounded-xl p-3 mb-4">
                        @foreach($errors->all() as $error)
                            <p class="text-xs text-red-500 flex items-center gap-2">
                                <iconify-icon icon="solar:danger-circle-linear" style="font-size: 14px;"></iconify-icon> {{ $error }}
                            </p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('login.admin') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-2">Email</label>
                        <div class="relative">
                            <iconify-icon icon="solar:letter-linear" class="absolute left-4 top-1/2 -translate-y-1/2 text-neutral-400" style="font-size: 18px;"></iconify-icon>
                            <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@email.com"
                                   class="w-full bg-neutral-50 border border-neutral-200 rounded-xl pl-11 pr-4 py-3 text-sm text-neutral-950 placeholder-neutral-400 focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400/20 focus:bg-white transition-all">
                        </div>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-2">Password</label>
                        <div class="relative">
                            <iconify-icon icon="solar:lock-keyhole-linear" class="absolute left-4 top-1/2 -translate-y-1/2 text-neutral-400" style="font-size: 18px;"></iconify-icon>
                            <input type="password" name="password" required placeholder="Masukkan password"
                                   class="w-full bg-neutral-50 border border-neutral-200 rounded-xl pl-11 pr-4 py-3 text-sm text-neutral-950 placeholder-neutral-400 focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400/20 focus:bg-white transition-all">
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded border-neutral-300 bg-neutral-50 text-yellow-400 focus:ring-yellow-400/20">
                            <label for="remember" class="text-xs text-neutral-500 cursor-pointer">Ingat saya</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="text-xs text-yellow-500 hover:text-yellow-600 transition-colors no-underline">Lupa password?</a>
                    </div>

                    <button type="submit" class="w-full bg-yellow-400 text-neutral-950 py-3 rounded-xl font-semibold text-xs uppercase tracking-widest hover:bg-yellow-500 active:scale-[0.98] transition-all shadow-lg shadow-yellow-200 flex items-center justify-center gap-2">
                        <iconify-icon icon="solar:login-2-linear" style="font-size: 16px;"></iconify-icon> Masuk
                    </button>
                </form>

                <div class="mt-5 text-center">
                    <a href="{{ route('login') }}" class="text-xs text-neutral-400 hover:text-neutral-950 transition-colors inline-flex items-center gap-1.5 no-underline">
                        <iconify-icon icon="solar:arrow-left-linear" style="font-size: 14px;"></iconify-icon> Kembali ke Pilih Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
