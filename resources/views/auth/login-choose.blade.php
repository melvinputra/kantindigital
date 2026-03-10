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
    <title>Pilih Login — KANTIN E-Canteen</title>
</head>
<body class="min-h-screen bg-[#FCFCFC] font-['Inter'] antialiased flex items-center justify-center p-4 md:p-6 relative overflow-hidden" style="background-image: radial-gradient(#e5e5e5 0.5px, transparent 0.5px); background-size: 24px 24px;">
    {{-- Gradient Orbs --}}
    <div class="absolute top-[-20%] right-[-10%] w-[600px] h-[600px] rounded-full bg-gradient-to-br from-yellow-300/60 via-amber-200/40 to-transparent blur-3xl"></div>
    <div class="absolute bottom-[-15%] left-[-10%] w-[500px] h-[500px] rounded-full bg-gradient-to-tr from-orange-200/50 via-yellow-100/30 to-transparent blur-3xl"></div>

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
                        <iconify-icon icon="solar:cup-hot-linear" style="font-size: 24px;" class="text-neutral-950"></iconify-icon>
                    </div>
                    <h2 class="text-2xl md:text-3xl font-semibold tracking-tight text-neutral-950 leading-tight mb-2">Pilih<br>Akun Kamu</h2>
                    <p class="text-sm text-neutral-950/60">Masuk sesuai jenis akunmu untuk mulai menggunakan KANTIN E-Canteen.</p>
                </div>
                <div class="relative z-10 hidden md:flex items-center gap-6 mt-6">
                    <div class="text-center">
                        <div class="text-lg font-bold text-neutral-950">3</div>
                        <div class="text-[10px] text-neutral-950/50 font-medium">Jenis Akun</div>
                    </div>
                    <div class="w-px h-8 bg-neutral-950/10"></div>
                    <div class="text-center">
                        <div class="text-lg font-bold text-neutral-950">1x</div>
                        <div class="text-[10px] text-neutral-950/50 font-medium">Klik Masuk</div>
                    </div>
                </div>
            </div>

            {{-- Right Panel - Selection --}}
            <div class="p-8 md:p-10">
                <div class="mb-6">
                    <h1 class="text-lg font-semibold text-neutral-950 tracking-tight mb-1">Pilih Akun</h1>
                    <p class="text-xs text-neutral-400">Masuk sesuai jenis akun kamu</p>
                </div>

                {{-- Role Selection --}}
                <div class="space-y-3">
                    <a href="{{ route('login.siswa') }}" class="group flex items-center gap-4 bg-neutral-50 border border-neutral-200 rounded-2xl p-4 hover:bg-yellow-50 hover:border-yellow-300 transition-all duration-300 no-underline">
                        <div class="w-12 h-12 rounded-xl bg-yellow-400 flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <iconify-icon icon="solar:square-academic-cap-linear" style="font-size: 22px;" class="text-neutral-950"></iconify-icon>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-sm font-semibold text-neutral-950 mb-0.5">Login Siswa</h3>
                            <p class="text-[11px] text-neutral-400">Pesan makanan & kelola saldo</p>
                        </div>
                        <iconify-icon icon="solar:arrow-right-linear" class="text-neutral-300 group-hover:text-yellow-500 transition-colors" style="font-size: 18px;"></iconify-icon>
                    </a>

                    <a href="{{ route('login.penjual') }}" class="group flex items-center gap-4 bg-neutral-50 border border-neutral-200 rounded-2xl p-4 hover:bg-neutral-100 hover:border-neutral-300 transition-all duration-300 no-underline">
                        <div class="w-12 h-12 rounded-xl bg-neutral-950 flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <iconify-icon icon="solar:shop-linear" style="font-size: 22px;" class="text-yellow-400"></iconify-icon>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-sm font-semibold text-neutral-950 mb-0.5">Login Penjual</h3>
                            <p class="text-[11px] text-neutral-400">Kelola stand & pesanan</p>
                        </div>
                        <iconify-icon icon="solar:arrow-right-linear" class="text-neutral-300 group-hover:text-neutral-950 transition-colors" style="font-size: 18px;"></iconify-icon>
                    </a>

                    <a href="{{ route('login.admin') }}" class="group flex items-center gap-4 bg-neutral-50 border border-neutral-200 rounded-2xl p-4 hover:bg-red-50 hover:border-red-300 transition-all duration-300 no-underline">
                        <div class="w-12 h-12 rounded-xl bg-red-500 flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <iconify-icon icon="solar:shield-check-linear" style="font-size: 22px;" class="text-white"></iconify-icon>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-sm font-semibold text-neutral-950 mb-0.5">Login Admin</h3>
                            <p class="text-[11px] text-neutral-400">Kelola sistem & pengguna</p>
                        </div>
                        <iconify-icon icon="solar:arrow-right-linear" class="text-neutral-300 group-hover:text-red-500 transition-colors" style="font-size: 18px;"></iconify-icon>
                    </a>
                </div>

                <div class="flex items-center gap-4 my-5">
                    <div class="flex-1 h-px bg-neutral-100"></div>
                    <span class="text-[10px] text-neutral-400 uppercase tracking-widest font-medium">baru?</span>
                    <div class="flex-1 h-px bg-neutral-100"></div>
                </div>

                <a href="{{ route('register') }}" class="w-full bg-neutral-950 text-white py-3 rounded-xl font-semibold text-xs uppercase tracking-widest hover:scale-[1.02] active:scale-[0.98] transition-all shadow-lg shadow-neutral-200 flex items-center justify-center gap-2 no-underline">
                    <iconify-icon icon="solar:user-plus-linear" style="font-size: 16px;"></iconify-icon> Daftar Akun Siswa
                </a>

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
