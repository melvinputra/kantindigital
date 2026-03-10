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
    <title>Daftar — KANTIN E-Canteen</title>
</head>
<body class="min-h-screen bg-[#FCFCFC] font-['Inter'] antialiased flex items-center justify-center p-4 md:p-6 relative overflow-hidden" style="background-image: radial-gradient(#e5e5e5 0.5px, transparent 0.5px); background-size: 24px 24px;">
    {{-- Gradient Orbs --}}
    <div class="absolute top-[-10%] left-[20%] w-[600px] h-[600px] rounded-full bg-gradient-to-br from-yellow-300/60 via-amber-200/40 to-transparent blur-3xl"></div>
    <div class="absolute bottom-[-20%] right-[-5%] w-[500px] h-[500px] rounded-full bg-gradient-to-tl from-orange-200/50 via-yellow-100/30 to-transparent blur-3xl"></div>

    <div class="w-full max-w-4xl relative z-10">
        {{-- Card --}}
        <div class="bg-white border border-neutral-200 rounded-[2rem] shadow-2xl shadow-neutral-200/60 grid grid-cols-1 md:grid-cols-2 overflow-hidden">
            {{-- Left Panel - Branding --}}
            <div class="bg-gradient-to-br from-yellow-400 via-amber-400 to-orange-400 p-8 md:p-10 flex flex-col justify-between relative overflow-hidden min-h-[200px] md:min-h-0">
                <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle, #000 1px, transparent 1px); background-size: 20px 20px;"></div>
                <div class="relative z-10">
                    <a href="/" class="text-2xl font-semibold tracking-tighter text-neutral-950 italic inline-block no-underline">KANTIN<span class="text-white">.</span></a>
                </div>
                <div class="relative z-10">
                    <div class="w-12 h-12 rounded-2xl bg-neutral-950/10 flex items-center justify-center mb-4">
                        <iconify-icon icon="solar:user-plus-linear" style="font-size: 24px;" class="text-neutral-950"></iconify-icon>
                    </div>
                    <h2 class="text-2xl md:text-3xl font-semibold tracking-tight text-neutral-950 leading-tight mb-2">Bergabung<br>Sekarang!</h2>
                    <p class="text-sm text-neutral-950/60">Daftar sebagai siswa dan mulai pesan makanan favoritmu.</p>
                </div>
                <div class="relative z-10 hidden md:block mt-6">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-1.5">
                            <iconify-icon icon="solar:check-circle-bold" class="text-neutral-950/40" style="font-size: 14px;"></iconify-icon>
                            <span class="text-[11px] text-neutral-950/50 font-medium">Gratis</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <iconify-icon icon="solar:check-circle-bold" class="text-neutral-950/40" style="font-size: 14px;"></iconify-icon>
                            <span class="text-[11px] text-neutral-950/50 font-medium">Cepat</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <iconify-icon icon="solar:check-circle-bold" class="text-neutral-950/40" style="font-size: 14px;"></iconify-icon>
                            <span class="text-[11px] text-neutral-950/50 font-medium">Mudah</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Panel - Form --}}
            <div class="p-8 md:p-10">
                <div class="mb-5">
                    <h1 class="text-lg font-semibold text-neutral-950 tracking-tight mb-1">Buat Akun Baru</h1>
                    <p class="text-xs text-neutral-400">Daftar sebagai siswa untuk mulai memesan</p>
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

                <form action="{{ route('register') }}" method="POST" class="space-y-3">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-1.5">Nama Lengkap</label>
                            <div class="relative">
                                <iconify-icon icon="solar:user-linear" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400" style="font-size: 16px;"></iconify-icon>
                                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama kamu"
                                       class="w-full bg-neutral-50 border border-neutral-200 rounded-xl pl-10 pr-3 py-2.5 text-sm text-neutral-950 placeholder-neutral-400 focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400/20 focus:bg-white transition-all">
                            </div>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-1.5">Email</label>
                            <div class="relative">
                                <iconify-icon icon="solar:letter-linear" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400" style="font-size: 16px;"></iconify-icon>
                                <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@contoh.com"
                                       class="w-full bg-neutral-50 border border-neutral-200 rounded-xl pl-10 pr-3 py-2.5 text-sm text-neutral-950 placeholder-neutral-400 focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400/20 focus:bg-white transition-all">
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-1.5">Password</label>
                            <div class="relative">
                                <iconify-icon icon="solar:lock-keyhole-linear" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400" style="font-size: 16px;"></iconify-icon>
                                <input type="password" name="password" required placeholder="Min. 8 karakter"
                                       class="w-full bg-neutral-50 border border-neutral-200 rounded-xl pl-10 pr-3 py-2.5 text-sm text-neutral-950 placeholder-neutral-400 focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400/20 focus:bg-white transition-all">
                            </div>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-1.5">Konfirmasi Password</label>
                            <div class="relative">
                                <iconify-icon icon="solar:lock-keyhole-linear" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400" style="font-size: 16px;"></iconify-icon>
                                <input type="password" name="password_confirmation" required placeholder="Ulangi password"
                                       class="w-full bg-neutral-50 border border-neutral-200 rounded-xl pl-10 pr-3 py-2.5 text-sm text-neutral-950 placeholder-neutral-400 focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400/20 focus:bg-white transition-all">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-neutral-950 text-white py-3 rounded-xl font-semibold text-xs uppercase tracking-widest hover:scale-[1.02] active:scale-[0.98] transition-all shadow-lg shadow-neutral-200 flex items-center justify-center gap-2 mt-1">
                        <iconify-icon icon="solar:user-plus-linear" style="font-size: 16px;"></iconify-icon> Daftar Sekarang
                    </button>
                </form>

                <div class="flex items-center gap-4 my-4">
                    <div class="flex-1 h-px bg-neutral-100"></div>
                    <span class="text-[10px] text-neutral-400 uppercase tracking-widest font-medium">atau</span>
                    <div class="flex-1 h-px bg-neutral-100"></div>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('login.siswa') }}" class="flex-1 bg-neutral-50 border border-neutral-200 py-2.5 rounded-xl text-[11px] font-medium text-neutral-500 hover:text-neutral-950 hover:border-neutral-300 hover:bg-neutral-100 transition-all flex items-center justify-center gap-1.5 no-underline">
                        <iconify-icon icon="solar:square-academic-cap-linear" style="font-size: 14px;"></iconify-icon> Login Siswa
                    </a>
                    <a href="{{ route('login.penjual') }}" class="flex-1 bg-neutral-50 border border-neutral-200 py-2.5 rounded-xl text-[11px] font-medium text-neutral-500 hover:text-neutral-950 hover:border-neutral-300 hover:bg-neutral-100 transition-all flex items-center justify-center gap-1.5 no-underline">
                        <iconify-icon icon="solar:shop-linear" style="font-size: 14px;"></iconify-icon> Login Penjual
                    </a>
                </div>

                <div class="mt-4 text-center">
                    <a href="/" class="text-xs text-neutral-400 hover:text-neutral-950 transition-colors inline-flex items-center gap-1.5 no-underline">
                        <iconify-icon icon="solar:arrow-left-linear" style="font-size: 14px;"></iconify-icon> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
