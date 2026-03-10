@extends('layouts.siswa')
@section('title', 'Dashboard')

@section('content')
<!-- Header & Wallet -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-12">
    <div class="lg:col-span-7 flex flex-col justify-center">
        <span class="text-[10px] font-bold text-yellow-500 uppercase tracking-[0.2em] block mb-2">Selamat Datang Kembali,</span>
        <h1 class="text-4xl font-semibold tracking-tighter text-neutral-950 mb-4">Mau makan apa <span class="text-neutral-400 italic">hari ini?</span></h1>
        <div class="flex flex-wrap gap-2">
            <span class="px-4 py-1.5 rounded-full bg-white border border-neutral-200 text-[10px] font-bold text-neutral-500 uppercase tracking-widest">#TefaKantin</span>
            <span class="px-4 py-1.5 rounded-full bg-white border border-neutral-200 text-[10px] font-bold text-neutral-500 uppercase tracking-widest">#HematNikmat</span>
        </div>
    </div>

    <div class="lg:col-span-5">
        <div class="bg-neutral-950 rounded-[2.5rem] p-8 text-white relative overflow-hidden group">
            <div class="absolute -bottom-8 -right-8 opacity-10 group-hover:scale-110 transition-transform duration-700 rotate-12">
                <iconify-icon icon="solar:wallet-money-linear" style="font-size: 180px;"></iconify-icon>
            </div>
            <div class="relative z-10">
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-1">Saku KANTIN</span>
                        <h3 class="text-3xl font-semibold tracking-tighter">Rp {{ number_format($user->balance, 0, ',', '.') }}</h3>
                    </div>
                    <a href="{{ route('siswa.wallet.index') }}" class="w-12 h-12 rounded-2xl bg-white/10 backdrop-blur-md border border-white/10 flex items-center justify-center hover:bg-yellow-400 hover:text-neutral-950 transition-all">
                        <iconify-icon icon="solar:add-circle-linear" style="font-size: 24px;"></iconify-icon>
                    </a>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('siswa.orders.index') }}" class="flex-1 bg-white text-neutral-950 py-3 rounded-xl font-semibold text-[10px] uppercase tracking-widest hover:bg-yellow-400 transition-all text-center">Riwayat</a>
                    <a href="{{ route('siswa.wallet.index') }}" class="flex-1 bg-white/10 backdrop-blur-md border border-white/10 text-white py-3 rounded-xl font-semibold text-[10px] uppercase tracking-widest hover:bg-white/20 transition-all text-center">Top Up</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-12">
    <div class="bg-white border border-neutral-100 rounded-[2rem] p-6 flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-green-50 text-green-500 flex items-center justify-center">
            <iconify-icon icon="solar:wallet-money-linear" style="font-size: 24px;"></iconify-icon>
        </div>
        <div>
            <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Saldo</span>
            <h4 class="text-lg font-semibold tracking-tighter text-neutral-950">Rp {{ number_format($user->balance, 0, ',', '.') }}</h4>
        </div>
    </div>
    <div class="bg-white border border-neutral-100 rounded-[2rem] p-6 flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center">
            <iconify-icon icon="solar:bag-check-linear" style="font-size: 24px;"></iconify-icon>
        </div>
        <div>
            <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Pesanan Aktif</span>
            <h4 class="text-lg font-semibold tracking-tighter text-neutral-950">{{ $activeOrders->count() }}</h4>
        </div>
    </div>
    <a href="{{ route('siswa.stands.index') }}" class="bg-yellow-400 border border-yellow-400 rounded-[2rem] p-6 flex items-center gap-4 group hover:shadow-xl hover:shadow-yellow-400/20 transition-all">
        <div class="w-12 h-12 rounded-2xl bg-neutral-950 text-yellow-400 flex items-center justify-center group-hover:scale-110 transition-transform">
            <iconify-icon icon="solar:shop-2-linear" style="font-size: 24px;"></iconify-icon>
        </div>
        <div>
            <span class="text-[10px] font-bold text-neutral-900/60 uppercase tracking-widest">Pesan Sekarang</span>
            <h4 class="text-lg font-semibold tracking-tighter text-neutral-950">Lihat Stand →</h4>
        </div>
    </a>
</div>

<!-- Active Orders -->
@if($activeOrders->isNotEmpty())
<div class="mb-12">
    <h2 class="text-xl font-semibold tracking-tight mb-6 flex items-center gap-3">
        Pesanan Aktif
        <span class="w-2 h-2 rounded-full bg-yellow-400 animate-ping"></span>
    </h2>
    <div class="space-y-4">
        @foreach($activeOrders as $order)
        @php
            $statusConfig = [
                'menunggu' => ['icon' => 'solar:clock-circle-linear', 'color' => 'text-yellow-500', 'bg' => 'bg-yellow-50', 'border' => 'border-yellow-400/30', 'label' => 'Menunggu', 'pct' => '25'],
                'diproses' => ['icon' => 'solar:chef-hat-linear', 'color' => 'text-blue-500', 'bg' => 'bg-blue-50', 'border' => 'border-blue-400/30', 'label' => 'Sedang Disiapkan', 'pct' => '65'],
                'siap'     => ['icon' => 'solar:check-circle-linear', 'color' => 'text-green-500', 'bg' => 'bg-green-50', 'border' => 'border-green-400/30', 'label' => 'Siap Diambil', 'pct' => '100'],
            ];
            $cfg = $statusConfig[$order->order_status] ?? $statusConfig['menunggu'];
        @endphp
        <div class="bg-white border {{ $cfg['border'] }} rounded-[2.5rem] p-6 shadow-sm flex flex-wrap items-center gap-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 h-full w-24 bg-gradient-to-l from-yellow-50 to-transparent opacity-50"></div>
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-neutral-950 flex items-center justify-center {{ $cfg['color'] }}">
                    <iconify-icon icon="{{ $cfg['icon'] }}" style="font-size: 28px;"></iconify-icon>
                </div>
                <div>
                    <h4 class="font-semibold text-sm tracking-tight">{{ $cfg['label'] }}</h4>
                    <p class="text-[11px] text-neutral-500 italic">{{ $order->stand->name }} — {{ $order->orderItems->count() }} Menu</p>
                    <p class="text-[10px] text-neutral-400 font-mono">{{ $order->order_code }}</p>
                </div>
            </div>
            <div class="flex-1 min-w-[200px] flex items-center gap-4">
                <div class="flex-1 h-1.5 bg-neutral-100 rounded-full overflow-hidden">
                    <div class="h-full bg-yellow-400 rounded-full transition-all duration-500" style="width: {{ $cfg['pct'] }}%"></div>
                </div>
                <span class="text-[10px] font-bold text-neutral-400">{{ $cfg['pct'] }}%</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-sm font-bold text-neutral-950 tracking-tighter">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                <a href="{{ route('siswa.orders.show', $order) }}" class="bg-neutral-50 hover:bg-neutral-100 text-neutral-950 px-6 py-3 rounded-xl font-semibold text-[10px] uppercase tracking-widest border border-neutral-200 transition-all">
                    Detail Pesanan
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

<!-- Menu & Stands -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
    <div class="lg:col-span-8">
        <h2 class="text-xl font-semibold tracking-tight mb-6">Menu Tersedia</h2>

        <!-- Food Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            @forelse($menus as $menu)
            <div class="group bg-white border border-neutral-100 rounded-[2.5rem] overflow-hidden hover:shadow-2xl hover:shadow-neutral-200/50 transition-all duration-500">
                <div class="h-48 overflow-hidden relative">
                    @if($menu->photo)
                        <img src="{{ asset('storage/' . $menu->photo) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="{{ $menu->name }}">
                    @else
                        <div class="w-full h-full bg-neutral-100 flex items-center justify-center">
                            <iconify-icon icon="solar:gallery-minimalistic-linear" class="text-neutral-300" style="font-size: 48px;"></iconify-icon>
                        </div>
                    @endif
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 rounded-full bg-white/90 backdrop-blur-md text-[9px] font-bold uppercase tracking-widest">Tersedia</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-semibold tracking-tight text-neutral-950">{{ $menu->name }}</h3>
                        <span class="text-sm font-bold text-neutral-950 tracking-tighter">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between mt-4">
                        <div class="flex items-center gap-2">
                            <iconify-icon icon="solar:shop-2-linear" class="text-yellow-500"></iconify-icon>
                            <span class="text-[10px] font-medium text-neutral-400">{{ $menu->stand->name }}</span>
                        </div>
                        <button onclick="addToCart({{ $menu->id }}, this)" class="w-10 h-10 rounded-xl bg-neutral-950 text-white flex items-center justify-center hover:bg-yellow-400 hover:text-neutral-950 transition-all">
                            <iconify-icon icon="solar:add-circle-linear" style="font-size: 20px;"></iconify-icon>
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full bg-white border border-neutral-100 rounded-[2.5rem] p-12 text-center">
                <iconify-icon icon="solar:box-minimalistic-linear" class="text-neutral-300 mb-4" style="font-size: 48px;"></iconify-icon>
                <p class="text-sm text-neutral-500">Belum ada menu tersedia.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Side Stand Selection -->
    <div class="lg:col-span-4 space-y-8">
        <div class="bg-white border border-neutral-200/60 rounded-[2.5rem] p-8">
            <h3 class="text-lg font-semibold tracking-tight mb-6 flex items-center justify-between">
                Pilih Stand
                <iconify-icon icon="solar:shop-linear" class="text-neutral-300"></iconify-icon>
            </h3>
            <div class="space-y-4">
                @foreach($stands as $stand)
                <a href="{{ route('siswa.stands.show', $stand) }}" class="w-full flex items-center gap-4 p-4 rounded-3xl bg-neutral-50 border border-transparent hover:border-yellow-400 transition-all group text-left block">
                    @php
                        $standInitials = collect(explode(' ', $stand->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                    @endphp
                    <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center text-neutral-950 font-bold shadow-sm group-hover:bg-yellow-400 transition-colors">{{ $standInitials }}</div>
                    <div class="flex-1">
                        <span class="text-sm font-semibold block">{{ $stand->name }}</span>
                        <span class="text-[10px] text-green-500 font-medium">Buka • {{ $stand->menus_count }} Menu</span>
                    </div>
                    <iconify-icon icon="solar:arrow-right-linear" class="opacity-0 group-hover:opacity-100 transition-all"></iconify-icon>
                </a>
                @endforeach
            </div>
        </div>

        {{-- Cart Summary Widget --}}
        @php $cartCount = array_sum(session('cart', [])); @endphp
        @if($cartCount > 0)
        <a href="{{ route('siswa.cart.index') }}" class="block bg-yellow-400 rounded-[2.5rem] p-8 relative overflow-hidden group shadow-xl shadow-yellow-400/20 hover:shadow-2xl transition-all">
            <iconify-icon icon="solar:cart-large-minimalistic-linear" class="absolute -bottom-4 -right-4 text-white/20 group-hover:scale-125 transition-transform duration-700" style="font-size: 120px;"></iconify-icon>
            <div class="relative z-10">
                <h4 class="text-neutral-950 font-semibold tracking-tight mb-2 text-sm">Keranjang Kamu</h4>
                <p class="text-[10px] text-neutral-900/60 font-medium leading-relaxed mb-4">Kamu punya <span class="font-bold text-neutral-950">{{ $cartCount }} item</span> di keranjang. Yuk checkout!</p>
                <span class="bg-neutral-950 text-white px-5 py-2.5 rounded-xl font-semibold text-[9px] uppercase tracking-widest inline-block group-hover:scale-105 transition-all">Lihat Keranjang →</span>
            </div>
        </a>
        @else
        <div class="bg-yellow-400 rounded-[2.5rem] p-8 relative overflow-hidden group shadow-xl shadow-yellow-400/20">
            <iconify-icon icon="solar:star-fall-linear" class="absolute -bottom-4 -right-4 text-white/20 group-hover:scale-125 transition-transform duration-700" style="font-size: 120px;"></iconify-icon>
            <div class="relative z-10">
                <h4 class="text-neutral-950 font-semibold tracking-tight mb-2 text-sm">Pesan Mudah!</h4>
                <p class="text-[10px] text-neutral-900/60 font-medium leading-relaxed mb-4">Tekan tombol <span class="font-bold text-neutral-950">+</span> pada menu untuk menambahkan ke keranjang.</p>
                <a href="{{ route('siswa.stands.index') }}" class="bg-neutral-950 text-white px-5 py-2.5 rounded-xl font-semibold text-[9px] uppercase tracking-widest inline-block hover:scale-105 transition-all">Lihat Semua Stand</a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
