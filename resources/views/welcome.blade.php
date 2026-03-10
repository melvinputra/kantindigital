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
    <title>KANTIN — Premium School Dining</title>
</head>
<body class="bg-[#FCFCFC] text-neutral-900 font-['Inter'] antialiased selection:bg-yellow-200" style="background-image: radial-gradient(#e5e5e5 0.5px, transparent 0.5px); background-size: 24px 24px;">

    {{-- Announcement Ticker --}}
    <div class="bg-neutral-950 text-white py-2 overflow-hidden border-b border-white/10">
        <div class="flex whitespace-nowrap animate-infinite-scroll gap-12 items-center">
            <span class="text-[10px] font-medium uppercase tracking-[0.2em] opacity-80 flex items-center gap-2">
                <iconify-icon icon="solar:stars-minimalistic-linear" class="text-yellow-400"></iconify-icon>
                Pesan sebelum istirahat & ambil tanpa antre
            </span>
            <span class="text-[10px] font-medium uppercase tracking-[0.2em] opacity-80 flex items-center gap-2">
                <iconify-icon icon="solar:stars-minimalistic-linear" class="text-yellow-400"></iconify-icon>
                Top up Canteen Pay untuk bayar lebih cepat
            </span>
            <span class="text-[10px] font-medium uppercase tracking-[0.2em] opacity-80 flex items-center gap-2">
                <iconify-icon icon="solar:stars-minimalistic-linear" class="text-yellow-400"></iconify-icon>
                {{ $standCount }} stand kantin siap melayani pesananmu
            </span>
            <span class="text-[10px] font-medium uppercase tracking-[0.2em] opacity-80 flex items-center gap-2">
                <iconify-icon icon="solar:stars-minimalistic-linear" class="text-yellow-400"></iconify-icon>
                Pesan sebelum istirahat & ambil tanpa antre
            </span>
            <span class="text-[10px] font-medium uppercase tracking-[0.2em] opacity-80 flex items-center gap-2">
                <iconify-icon icon="solar:stars-minimalistic-linear" class="text-yellow-400"></iconify-icon>
                Top up Canteen Pay untuk bayar lebih cepat
            </span>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="sticky top-0 z-50 px-3 sm:px-6 py-4">
        <div class="max-w-7xl mx-auto">
            <div class="bg-white/70 backdrop-blur-xl border border-neutral-200/50 rounded-[2rem] px-4 sm:px-8 h-16 flex items-center justify-between shadow-sm shadow-neutral-100">
                <div class="flex items-center gap-4 md:gap-12">
                    <a href="/" class="text-xl font-semibold tracking-tighter text-neutral-950 italic">KANTIN<span class="text-yellow-400">.</span></a>
                    <div class="hidden md:flex items-center gap-8">
                        <a href="#fitur" class="text-xs font-medium text-neutral-500 hover:text-neutral-950 transition-all flex items-center gap-1.5">
                            <iconify-icon icon="solar:widget-linear"></iconify-icon> Fitur
                        </a>
                        <a href="#menu" class="text-xs font-medium text-neutral-500 hover:text-neutral-950 transition-all flex items-center gap-1.5">
                            <iconify-icon icon="solar:plate-linear"></iconify-icon> Menu
                        </a>
                        <a href="#cara-kerja" class="text-xs font-medium text-neutral-500 hover:text-neutral-950 transition-all flex items-center gap-1.5">
                            <iconify-icon icon="solar:routing-linear"></iconify-icon> Cara Kerja
                        </a>
                    </div>
                </div>
                <div class="flex items-center gap-2 sm:gap-4">
                    {{-- Hamburger button (mobile only) --}}
                    <button id="welcomeMobileMenuBtn" onclick="toggleWelcomeMobileMenu()" class="md:hidden w-9 h-9 flex items-center justify-center rounded-xl border border-neutral-200 bg-neutral-50 hover:bg-neutral-950 hover:text-white transition-all text-neutral-600">
                        <iconify-icon id="welcomeMenuIcon" icon="solar:hamburger-menu-linear" style="font-size:20px;"></iconify-icon>
                    </button>
                    @auth
                        @if(auth()->user()->role === 'siswa')
                            <div class="hidden sm:flex flex-col items-end">
                                <span class="text-[9px] uppercase tracking-widest text-neutral-400 font-semibold">Saldo Tersedia</span>
                                <span class="text-sm font-semibold tracking-tight text-neutral-950">Rp {{ number_format(auth()->user()->balance, 0, ',', '.') }}</span>
                            </div>
                            <div class="h-8 w-px bg-neutral-200 hidden sm:block"></div>
                        @endif
                        <a href="{{ auth()->user()->role === 'siswa' ? route('siswa.dashboard') : (auth()->user()->role === 'admin' ? route('admin.dashboard') : route('penjual.dashboard')) }}"
                           class="w-10 h-10 rounded-full bg-neutral-950 text-white flex items-center justify-center hover:bg-yellow-400 hover:text-neutral-950 transition-all duration-500 shadow-lg shadow-neutral-200">
                            <iconify-icon icon="solar:user-circle-linear" style="font-size: 20px;" stroke-width="1.5"></iconify-icon>
                        </a>
                    @else
                        <div class="relative group">
                            <button class="w-10 h-10 rounded-full bg-neutral-950 text-white flex items-center justify-center hover:bg-yellow-400 hover:text-neutral-950 transition-all duration-500 shadow-lg shadow-neutral-200">
                                <iconify-icon icon="solar:user-circle-linear" style="font-size: 20px;" stroke-width="1.5"></iconify-icon>
                            </button>
                            <div class="absolute right-0 top-full mt-2 w-48 bg-white border border-neutral-100 rounded-2xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 overflow-hidden">
                                <a href="{{ route('login.siswa') }}" class="flex items-center gap-3 px-4 py-3 text-xs font-medium text-neutral-600 hover:bg-neutral-50 hover:text-neutral-950 transition-colors">
                                    <iconify-icon icon="solar:square-academic-cap-linear" style="font-size: 18px;"></iconify-icon> Login Siswa
                                </a>
                                <a href="{{ route('login.penjual') }}" class="flex items-center gap-3 px-4 py-3 text-xs font-medium text-neutral-600 hover:bg-neutral-50 hover:text-neutral-950 transition-colors border-t border-neutral-50">
                                    <iconify-icon icon="solar:shop-linear" style="font-size: 18px;"></iconify-icon> Login Penjual
                                </a>
                                <a href="{{ route('login.admin') }}" class="flex items-center gap-3 px-4 py-3 text-xs font-medium text-neutral-600 hover:bg-neutral-50 hover:text-neutral-950 transition-colors border-t border-neutral-50">
                                    <iconify-icon icon="solar:shield-check-linear" style="font-size: 18px;"></iconify-icon> Login Admin
                                </a>
                            </div>
                        </div>
                    @endauth
                </div>
            </div>

            {{-- Mobile Menu Panel --}}
            <div id="welcomeMobileMenu" class="hidden md:hidden mt-2 bg-white/95 backdrop-blur-xl border border-neutral-200/50 rounded-[1.5rem] p-4 shadow-lg">
                <div class="flex flex-col gap-1">
                    <a href="#fitur" onclick="closeWelcomeMobileMenu()" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-neutral-600 hover:bg-neutral-50 hover:text-neutral-950 transition-all">
                        <iconify-icon icon="solar:widget-linear" style="font-size:18px;"></iconify-icon> Fitur
                    </a>
                    <a href="#menu" onclick="closeWelcomeMobileMenu()" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-neutral-600 hover:bg-neutral-50 hover:text-neutral-950 transition-all">
                        <iconify-icon icon="solar:plate-linear" style="font-size:18px;"></iconify-icon> Menu
                    </a>
                    <a href="#cara-kerja" onclick="closeWelcomeMobileMenu()" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-neutral-600 hover:bg-neutral-50 hover:text-neutral-950 transition-all">
                        <iconify-icon icon="solar:routing-linear" style="font-size:18px;"></iconify-icon> Cara Kerja
                    </a>
                    @guest
                    <hr class="border-neutral-100 my-1">
                    <a href="{{ route('login.siswa') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-neutral-600 hover:bg-neutral-50 hover:text-neutral-950 transition-all">
                        <iconify-icon icon="solar:square-academic-cap-linear" style="font-size:18px;"></iconify-icon> Login Siswa
                    </a>
                    <a href="{{ route('login.penjual') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-neutral-600 hover:bg-neutral-50 hover:text-neutral-950 transition-all">
                        <iconify-icon icon="solar:shop-linear" style="font-size:18px;"></iconify-icon> Login Penjual
                    </a>
                    @endguest
                    @auth
                    <hr class="border-neutral-100 my-1">
                    <a href="{{ auth()->user()->role === 'siswa' ? route('siswa.dashboard') : (auth()->user()->role === 'admin' ? route('admin.dashboard') : route('penjual.dashboard')) }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-neutral-600 hover:bg-neutral-50 hover:text-neutral-950 transition-all">
                        <iconify-icon icon="solar:home-2-linear" style="font-size:18px;"></iconify-icon> Dashboard
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Enhanced Bento Hero --}}
    <section class="pt-6 pb-12 px-3 sm:px-6" id="home">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-5">

            {{-- Main Featured Card --}}
            <div class="lg:col-span-8 group relative bg-neutral-950 rounded-[3rem] p-8 md:p-12 overflow-hidden flex flex-col justify-end min-h-[420px]">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-neutral-800/40 via-transparent to-transparent"></div>

                <div class="relative z-10">
                    <div class="flex items-center gap-2 mb-6">
                        <span class="px-3 py-1 rounded-full bg-white/10 backdrop-blur text-white text-[9px] font-semibold uppercase tracking-widest border border-white/10">Sistem Pre-Order</span>
                        <span class="w-2 h-2 rounded-full bg-yellow-400 animate-pulse"></span>
                    </div>
                    <h1 class="text-3xl md:text-5xl font-semibold tracking-tighter text-white leading-[1] mb-3">
                        Udah Siap, <br> <span class="text-neutral-500">Sebelum Kamu Lapar.</span>
                    </h1>
                    <p class="text-sm text-neutral-400 max-w-md mb-6">Pesan makanan sebelum jam istirahat dan ambil tanpa ribet. Tanpa antre, lebih cepat & praktis.</p>
                    <div class="flex flex-wrap gap-4">
                        @auth
                            <a href="{{ route('siswa.stands.index') }}" class="bg-yellow-400 text-neutral-950 px-8 py-4 rounded-2xl font-semibold text-xs hover:scale-105 transition-all shadow-xl shadow-yellow-400/20 inline-flex items-center gap-2">
                                <iconify-icon icon="solar:cart-large-2-linear"></iconify-icon> Pesan Sekarang
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="bg-yellow-400 text-neutral-950 px-8 py-4 rounded-2xl font-semibold text-xs hover:scale-105 transition-all shadow-xl shadow-yellow-400/20 inline-flex items-center gap-2">
                                <iconify-icon icon="solar:cart-large-2-linear"></iconify-icon> Pesan Sekarang
                            </a>
                        @endauth
                        <a href="#menu" class="bg-white/5 backdrop-blur text-white border border-white/10 px-8 py-4 rounded-2xl font-semibold text-xs hover:bg-white/10 transition-all inline-flex items-center gap-2">
                            <iconify-icon icon="solar:eye-linear"></iconify-icon> Lihat Menu
                        </a>
                    </div>
                </div>

                {{-- Abstract Visual --}}
                <div class="absolute top-1/2 -right-20 -translate-y-1/2 opacity-10 group-hover:opacity-20 transition-opacity duration-1000">
                    <iconify-icon icon="solar:hamburger-tuna-linear" style="font-size: 300px; color: white;"></iconify-icon>
                </div>
            </div>

            {{-- Side Cards --}}
            <div class="lg:col-span-4 grid grid-cols-1 gap-5">
                {{-- Canteen Pay Card --}}
                <div class="bg-white border border-neutral-200/60 rounded-[3rem] p-6 flex flex-col justify-between group hover:shadow-2xl hover:shadow-neutral-200/40 transition-all duration-500">
                    <div class="flex justify-between items-start">
                        <div class="w-12 h-12 bg-neutral-50 rounded-2xl border border-neutral-100 flex items-center justify-center text-neutral-950 group-hover:bg-yellow-400 transition-colors">
                            <iconify-icon icon="solar:wallet-linear" style="font-size: 24px;" stroke-width="1.5"></iconify-icon>
                        </div>
                        <div class="text-right">
                            <span class="text-[9px] font-bold text-neutral-400 uppercase tracking-widest block mb-1">Canteen Pay</span>
                            <span class="text-xs font-semibold text-green-500 bg-green-50 px-2 py-1 rounded-lg">Aktif</span>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-xl font-semibold tracking-tight mb-2">Bayar Digital</h3>
                        <p class="text-xs text-neutral-500 font-normal leading-relaxed">Sistem saldo digital untuk pembayaran yang mudah dan cepat tanpa uang tunai.</p>
                    </div>
                </div>

                {{-- Register / Top Up Card --}}
                @auth
                    <a href="{{ auth()->user()->role === 'siswa' ? route('siswa.wallet.index') : route('penjual.dashboard') }}"
                       class="bg-neutral-50 border border-dashed border-neutral-300 rounded-[3rem] p-6 flex flex-col items-center justify-center gap-3 group cursor-pointer hover:bg-white hover:border-solid hover:border-yellow-400 transition-all duration-500 no-underline">
                        <div class="w-14 h-14 rounded-full bg-white flex items-center justify-center shadow-sm border border-neutral-100 group-hover:scale-110 transition-transform">
                            <iconify-icon icon="solar:add-circle-linear" style="font-size: 28px;" class="text-neutral-400 group-hover:text-yellow-500 transition-colors"></iconify-icon>
                        </div>
                        <div class="text-center">
                            <h3 class="text-base font-semibold tracking-tight text-neutral-950">{{ auth()->user()->role === 'siswa' ? 'Top Up Saldo' : 'Dashboard' }}</h3>
                            <p class="text-[10px] text-neutral-400 uppercase tracking-widest font-medium">{{ auth()->user()->role === 'siswa' ? 'Isi saldo Canteen Pay' : 'Kelola stand kamu' }}</p>
                        </div>
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="bg-neutral-50 border border-dashed border-neutral-300 rounded-[3rem] p-6 flex flex-col items-center justify-center gap-3 group cursor-pointer hover:bg-white hover:border-solid hover:border-yellow-400 transition-all duration-500 no-underline">
                        <div class="w-14 h-14 rounded-full bg-white flex items-center justify-center shadow-sm border border-neutral-100 group-hover:scale-110 transition-transform">
                            <iconify-icon icon="solar:add-circle-linear" style="font-size: 28px;" class="text-neutral-400 group-hover:text-yellow-500 transition-colors"></iconify-icon>
                        </div>
                        <div class="text-center">
                            <h3 class="text-base font-semibold tracking-tight text-neutral-950">Daftar Sekarang</h3>
                            <p class="text-[10px] text-neutral-400 uppercase tracking-widest font-medium">Buat akun siswa gratis</p>
                        </div>
                    </a>
                @endauth
            </div>
        </div>
    </section>

    {{-- Live Status Pill --}}
    <div class="max-w-7xl mx-auto px-3 sm:px-6 mb-12">
        <div class="bg-white border border-neutral-100 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3 shadow-sm">
            <div class="flex items-center gap-4">
                <p class="text-xs text-neutral-500 font-medium">
                    <span class="text-neutral-950 font-semibold">{{ $orderToday }} pesanan</span> sudah dipesan hari ini
                </p>
            </div>
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-neutral-400">{{ $standCount }} Stand Aktif</span>
                </div>
                <div class="flex items-center gap-2">
                    <iconify-icon icon="solar:menu-dots-bold" class="text-neutral-400"></iconify-icon>
                    <span class="text-xs font-semibold">{{ $menuCount }} Menu</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Feature Section --}}
    <section id="fitur" class="py-16 sm:py-32 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-3 sm:px-6">
            <div class="text-center mb-20">
                <span class="text-[10px] font-bold text-yellow-500 uppercase tracking-[0.2em] block mb-4">Fitur Unggulan</span>
                <h2 class="text-4xl md:text-5xl font-semibold tracking-tighter">Semua yang kamu <span class="text-neutral-300 italic">butuhkan.</span></h2>
                <p class="text-sm text-neutral-500 mt-4 max-w-md mx-auto">Pengalaman kantin digital terbaik untuk siswa dan penjual.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                {{-- Feature 1: Pre-Order --}}
                <div class="group bg-white border border-neutral-200/60 rounded-[2rem] p-8 hover:shadow-2xl hover:shadow-neutral-200/40 transition-all duration-500">
                    <div class="w-14 h-14 rounded-2xl bg-neutral-50 border border-neutral-100 flex items-center justify-center mb-6 group-hover:bg-yellow-400 transition-colors duration-500">
                        <iconify-icon icon="solar:smartphone-2-linear" style="font-size: 28px;" class="text-neutral-700"></iconify-icon>
                    </div>
                    <h4 class="text-lg font-semibold tracking-tight mb-2">Pre-Order Online</h4>
                    <p class="text-xs text-neutral-500 leading-relaxed">Pesan makanan langsung dari HP sebelum jam istirahat. Tidak perlu antre lagi.</p>
                </div>

                {{-- Feature 2: Canteen Pay --}}
                <div class="group bg-white border border-neutral-200/60 rounded-[2rem] p-8 hover:shadow-2xl hover:shadow-neutral-200/40 transition-all duration-500">
                    <div class="w-14 h-14 rounded-2xl bg-neutral-50 border border-neutral-100 flex items-center justify-center mb-6 group-hover:bg-yellow-400 transition-colors duration-500">
                        <iconify-icon icon="solar:wallet-linear" style="font-size: 28px;" class="text-neutral-700"></iconify-icon>
                    </div>
                    <h4 class="text-lg font-semibold tracking-tight mb-2">Canteen Pay</h4>
                    <p class="text-xs text-neutral-500 leading-relaxed">Sistem saldo digital untuk pembayaran yang mudah dan cepat tanpa uang tunai.</p>
                </div>

                {{-- Feature 3: Pilih Waktu --}}
                <div class="group bg-white border border-neutral-200/60 rounded-[2rem] p-8 hover:shadow-2xl hover:shadow-neutral-200/40 transition-all duration-500">
                    <div class="w-14 h-14 rounded-2xl bg-neutral-50 border border-neutral-100 flex items-center justify-center mb-6 group-hover:bg-yellow-400 transition-colors duration-500">
                        <iconify-icon icon="solar:clock-circle-linear" style="font-size: 28px;" class="text-neutral-700"></iconify-icon>
                    </div>
                    <h4 class="text-lg font-semibold tracking-tight mb-2">Pilih Waktu Ambil</h4>
                    <p class="text-xs text-neutral-500 leading-relaxed">Pilih pengambilan saat Istirahat 1 atau Istirahat 2 sesuai jadwalmu.</p>
                </div>

                {{-- Feature 4: Multi Stand --}}
                <div class="group bg-white border border-neutral-200/60 rounded-[2rem] p-8 hover:shadow-2xl hover:shadow-neutral-200/40 transition-all duration-500">
                    <div class="w-14 h-14 rounded-2xl bg-neutral-50 border border-neutral-100 flex items-center justify-center mb-6 group-hover:bg-yellow-400 transition-colors duration-500">
                        <iconify-icon icon="solar:shop-linear" style="font-size: 28px;" class="text-neutral-700"></iconify-icon>
                    </div>
                    <h4 class="text-lg font-semibold tracking-tight mb-2">Multi Stand</h4>
                    <p class="text-xs text-neutral-500 leading-relaxed">Pilih dari {{ $standCount }} stand kantin berbeda dengan beragam menu makanan dan minuman.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Menu Preview --}}
    <section id="menu" class="py-12 sm:py-24 relative">
        <div class="max-w-7xl mx-auto px-3 sm:px-6">
            <div class="flex items-end justify-between mb-16">
                <div>
                    <span class="text-[10px] font-bold text-yellow-500 uppercase tracking-[0.2em] block mb-3">Katalog Kantin</span>
                    <h2 class="text-4xl font-semibold tracking-tighter">Menu Favorit</h2>
                </div>
                <div class="hidden sm:flex items-center gap-2">
                    @auth
                        <a href="{{ route('siswa.stands.index') }}" class="text-xs font-semibold text-neutral-500 hover:text-neutral-950 transition-all flex items-center gap-1.5">
                            Lihat Semua <iconify-icon icon="solar:arrow-right-linear"></iconify-icon>
                        </a>
                    @endauth
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @forelse ($featuredMenus as $menu)
                <div class="group bg-white border border-neutral-200/60 rounded-[2.5rem] p-4 hover:shadow-2xl hover:shadow-neutral-200/50 transition-all duration-700">
                    <div class="aspect-[4/3] rounded-[2rem] overflow-hidden bg-neutral-100 relative mb-6">
                        @if ($menu->photo)
                            <img src="{{ asset('storage/' . $menu->photo) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000" alt="{{ $menu->name }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-neutral-100">
                                <iconify-icon icon="solar:plate-linear" style="font-size: 64px;" class="text-neutral-300"></iconify-icon>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    <div class="px-4 pb-4">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-xl font-semibold tracking-tight text-neutral-950 mb-1">{{ $menu->name }}</h3>
                                <span class="text-[10px] text-neutral-400 flex items-center gap-1 font-medium">
                                    <iconify-icon icon="solar:shop-linear"></iconify-icon> {{ $menu->stand->name ?? 'Stand Kantin' }}
                                </span>
                            </div>
                            <span class="text-lg font-semibold text-neutral-950">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                        </div>
                        @auth
                            <a href="{{ route('siswa.stands.index') }}" class="block w-full py-4 rounded-2xl bg-neutral-50 text-neutral-950 text-[11px] font-bold uppercase tracking-widest hover:bg-neutral-950 hover:text-white transition-all duration-300 border border-neutral-100 text-center no-underline">
                                Pesan Sekarang
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="block w-full py-4 rounded-2xl bg-neutral-50 text-neutral-950 text-[11px] font-bold uppercase tracking-widest hover:bg-neutral-950 hover:text-white transition-all duration-300 border border-neutral-100 text-center no-underline">
                                Pesan Sekarang
                            </a>
                        @endauth
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-16 text-neutral-400">
                    <iconify-icon icon="solar:plate-linear" style="font-size: 48px;"></iconify-icon>
                    <p class="mt-4 text-sm font-medium">Belum ada menu tersedia saat ini.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Cara Kerja (How it Works) --}}
    <section id="cara-kerja" class="py-10 sm:py-16 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-3 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="relative">
                    <span class="text-[10px] font-bold text-yellow-500 uppercase tracking-[0.2em] block mb-4">Cara Kerja</span>
                    <h2 class="text-3xl md:text-4xl font-semibold tracking-tighter leading-[1.1] mb-6">4 langkah mudah <br> untuk <span class="text-neutral-300 italic">memesan.</span></h2>

                    <div class="space-y-6">
                        <div class="flex gap-6 group">
                            <div class="flex-shrink-0 w-12 h-12 rounded-2xl bg-neutral-50 flex items-center justify-center border border-neutral-100 group-hover:bg-yellow-400 transition-colors duration-500">
                                <span class="text-lg font-bold text-neutral-950">1</span>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold mb-2">Login / Daftar</h4>
                                <p class="text-sm text-neutral-500 font-normal leading-relaxed">Masuk dengan akun siswa kamu atau daftar baru jika belum punya.</p>
                            </div>
                        </div>
                        <div class="flex gap-6 group">
                            <div class="flex-shrink-0 w-12 h-12 rounded-2xl bg-neutral-50 flex items-center justify-center border border-neutral-100 group-hover:bg-yellow-400 transition-colors duration-500">
                                <span class="text-lg font-bold text-neutral-950">2</span>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold mb-2">Pilih Stand & Menu</h4>
                                <p class="text-sm text-neutral-500 font-normal leading-relaxed">Jelajahi {{ $standCount }} stand kantin dan pilih menu makanan favoritmu.</p>
                            </div>
                        </div>
                        <div class="flex gap-6 group">
                            <div class="flex-shrink-0 w-12 h-12 rounded-2xl bg-neutral-50 flex items-center justify-center border border-neutral-100 group-hover:bg-yellow-400 transition-colors duration-500">
                                <span class="text-lg font-bold text-neutral-950">3</span>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold mb-2">Bayar</h4>
                                <p class="text-sm text-neutral-500 font-normal leading-relaxed">Bayar dengan Canteen Pay atau cash saat pengambilan.</p>
                            </div>
                        </div>
                        <div class="flex gap-6 group">
                            <div class="flex-shrink-0 w-12 h-12 rounded-2xl bg-neutral-50 flex items-center justify-center border border-neutral-100 group-hover:bg-yellow-400 transition-colors duration-500">
                                <span class="text-lg font-bold text-neutral-950">4</span>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold mb-2">Ambil Pesanan</h4>
                                <p class="text-sm text-neutral-500 font-normal leading-relaxed">Ambil pesananmu di stand kantin saat jam istirahat.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Abstract Card Layout --}}
                <div class="relative h-[380px] flex items-center justify-center">
                    <div class="absolute inset-0 bg-yellow-400/5 rounded-[4rem] blur-3xl"></div>
                    <div class="absolute top-10 left-0 w-64 bg-white p-6 rounded-3xl shadow-xl shadow-neutral-200/50 border border-neutral-100 z-10 transform -rotate-6 hover:-rotate-3 transition-transform">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-8 h-8 rounded-full bg-yellow-400 flex items-center justify-center">
                                <iconify-icon icon="solar:cart-check-linear" style="font-size: 16px;"></iconify-icon>
                            </div>
                            <div>
                                <span class="text-xs font-semibold block">Pesanan Siap!</span>
                                <span class="text-[10px] text-neutral-400">Stand Kantin 1</span>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <div class="h-2 w-full bg-neutral-50 rounded-full"></div>
                            <div class="h-2 w-2/3 bg-neutral-50 rounded-full"></div>
                        </div>
                    </div>
                    <div class="w-72 bg-neutral-950 p-8 rounded-[2.5rem] shadow-2xl shadow-neutral-400 relative z-20 transform hover:scale-105 transition-transform duration-500">
                        <iconify-icon icon="solar:shield-check-linear" class="text-yellow-400 text-4xl mb-6"></iconify-icon>
                        <h4 class="text-white text-xl font-semibold mb-2">Aman & Terjamin</h4>
                        <p class="text-neutral-400 text-xs leading-relaxed">Semua transaksi tercatat rapi. Bayar cashless atau tunai, semuanya aman.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats Section --}}
    <section class="py-14 bg-neutral-950 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-neutral-800/30 via-transparent to-transparent"></div>
        <div class="max-w-7xl mx-auto px-3 sm:px-6 relative z-10">
            <div class="text-center mb-10">
                <span class="text-[10px] font-bold text-yellow-400 uppercase tracking-[0.2em] block mb-3">Dalam Angka</span>
                <h2 class="text-3xl md:text-4xl font-semibold tracking-tighter">E-Canteen <span class="text-neutral-600 italic">saat ini.</span></h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white/5 backdrop-blur border border-white/10 rounded-[2rem] p-6 text-center group hover:bg-white/10 transition-all duration-500">
                    <div class="text-4xl font-bold text-yellow-400 mb-2 tracking-tighter">{{ $standCount }}</div>
                    <p class="text-sm text-neutral-400 font-medium uppercase tracking-widest">Total Stand</p>
                </div>
                <div class="bg-white/5 backdrop-blur border border-white/10 rounded-[2rem] p-6 text-center group hover:bg-white/10 transition-all duration-500">
                    <div class="text-4xl font-bold text-yellow-400 mb-2 tracking-tighter">{{ $menuCount }}</div>
                    <p class="text-sm text-neutral-400 font-medium uppercase tracking-widest">Total Menu</p>
                </div>
                <div class="bg-white/5 backdrop-blur border border-white/10 rounded-[2rem] p-6 text-center group hover:bg-white/10 transition-all duration-500">
                    <div class="text-4xl font-bold text-yellow-400 mb-2 tracking-tighter">{{ $orderToday }}</div>
                    <p class="text-sm text-neutral-400 font-medium uppercase tracking-widest">Pesanan Hari Ini</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    @guest
    <section class="py-14 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-3 sm:px-6">
            <div class="bg-neutral-950 rounded-[3rem] p-8 md:p-12 text-center relative overflow-hidden">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_var(--tw-gradient-stops))] from-yellow-400/10 via-transparent to-transparent"></div>
                <div class="relative z-10">
                    <span class="text-[10px] font-bold text-yellow-400 uppercase tracking-[0.2em] block mb-4">Siap Pesan Makanan?</span>
                    <h2 class="text-3xl md:text-4xl font-semibold tracking-tighter text-white mb-3">Bergabunglah sekarang.</h2>
                    <p class="text-sm text-neutral-500 max-w-md mx-auto mb-6">Nikmati kemudahan pre-order kantin sekolah. Tanpa antre, cepat, dan praktis.</p>
                    <div class="flex flex-wrap gap-4 justify-center">
                        <a href="{{ route('login.siswa') }}" class="bg-yellow-400 text-neutral-950 px-10 py-4 rounded-2xl font-semibold text-xs hover:scale-105 transition-all shadow-xl shadow-yellow-400/20 inline-flex items-center gap-2 no-underline">
                            <iconify-icon icon="solar:square-academic-cap-linear"></iconify-icon> Login Siswa
                        </a>
                        <a href="{{ route('login.penjual') }}" class="bg-white/5 backdrop-blur text-white border border-white/10 px-10 py-4 rounded-2xl font-semibold text-xs hover:bg-white/10 transition-all inline-flex items-center gap-2 no-underline">
                            <iconify-icon icon="solar:shop-linear"></iconify-icon> Login Penjual
                        </a>
                    </div>
                    <p class="text-xs text-neutral-600 mt-6">Belum punya akun? <a href="{{ route('register') }}" class="text-yellow-400 hover:text-yellow-300 underline">Daftar gratis di sini</a></p>
                </div>
            </div>
        </div>
    </section>
    @endguest

    {{-- Footer --}}
    <footer class="bg-white py-10 border-t border-neutral-100">
        <div class="max-w-7xl mx-auto px-3 sm:px-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-8 mb-10">
                <div>
                    <a href="/" class="text-2xl font-semibold tracking-tighter text-neutral-950 italic block mb-4 no-underline">KANTIN<span class="text-yellow-400">.</span></a>
                    <p class="text-sm text-neutral-400 max-w-xs">Sistem pre-order kantin sekolah yang modern. Pesan, bayar, dan ambil tanpa antre.</p>
                </div>
                <div class="flex gap-16">
                    <div class="flex flex-col gap-4">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-neutral-950">Aplikasi</span>
                        <a href="#menu" class="text-sm text-neutral-500 hover:text-neutral-950 no-underline">Menu</a>
                        <a href="#cara-kerja" class="text-sm text-neutral-500 hover:text-neutral-950 no-underline">Cara Kerja</a>
                        <a href="#fitur" class="text-sm text-neutral-500 hover:text-neutral-950 no-underline">Fitur</a>
                    </div>
                    <div class="flex flex-col gap-4">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-neutral-950">Akun</span>
                        <a href="{{ route('login.siswa') }}" class="text-sm text-neutral-500 hover:text-neutral-950 no-underline">Login Siswa</a>
                        <a href="{{ route('login.penjual') }}" class="text-sm text-neutral-500 hover:text-neutral-950 no-underline">Login Penjual</a>
                        <a href="{{ route('register') }}" class="text-sm text-neutral-500 hover:text-neutral-950 no-underline">Daftar</a>
                    </div>
                </div>
            </div>
            <div class="pt-10 border-t border-neutral-50 flex flex-col md:flex-row justify-between gap-6">
                <p class="text-[10px] font-medium text-neutral-400 uppercase tracking-widest">&copy; {{ date('Y') }} KANTIN E-Canteen System. All rights reserved.</p>
                <div class="flex gap-6">
                    <iconify-icon icon="solar:cup-hot-linear" class="text-neutral-400 hover:text-neutral-950 cursor-pointer text-lg"></iconify-icon>
                    <iconify-icon icon="solar:heart-linear" class="text-neutral-400 hover:text-neutral-950 cursor-pointer text-lg"></iconify-icon>
                </div>
            </div>
        </div>
    </footer>

    <style>
        @keyframes scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-infinite-scroll {
            display: flex;
            width: fit-content;
            animation: scroll 30s linear infinite;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
    <script>
        function toggleWelcomeMobileMenu() {
            const menu = document.getElementById('welcomeMobileMenu');
            const icon = document.getElementById('welcomeMenuIcon');
            menu.classList.toggle('hidden');
            icon.setAttribute('icon', menu.classList.contains('hidden') ? 'solar:hamburger-menu-linear' : 'solar:close-circle-linear');
        }
        function closeWelcomeMobileMenu() {
            document.getElementById('welcomeMobileMenu').classList.add('hidden');
            document.getElementById('welcomeMenuIcon').setAttribute('icon', 'solar:hamburger-menu-linear');
        }
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            const menu = document.getElementById('welcomeMobileMenu');
            const btn = document.getElementById('welcomeMobileMenuBtn');
            if (menu && !menu.classList.contains('hidden') && !menu.contains(e.target) && !btn.contains(e.target)) {
                closeWelcomeMobileMenu();
            }
        });
    </script>

</body>
</html>
