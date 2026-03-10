@extends('layouts.siswa')
@section('title', $stand->name)

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-8">
    <div>
        <a href="{{ route('siswa.stands.index') }}" class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest hover:text-neutral-950 transition-all inline-flex items-center gap-1 mb-2">
            <iconify-icon icon="solar:arrow-left-linear" style="font-size: 14px;"></iconify-icon> Kembali
        </a>
        <h1 class="text-3xl font-semibold tracking-tighter text-neutral-950">Menu {{ $stand->name }}</h1>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('siswa.cart.index') }}" class="bg-white border border-neutral-200 text-neutral-950 px-6 py-3 rounded-xl font-semibold text-[10px] uppercase tracking-widest hover:border-yellow-400 transition-all inline-flex items-center gap-2">
            <iconify-icon icon="solar:cart-large-minimalistic-linear" style="font-size: 18px;"></iconify-icon>
            Keranjang
            @php $cartCount = array_sum(session('cart', [])); @endphp
            @if($cartCount > 0)
            <span class="w-5 h-5 bg-yellow-400 text-neutral-950 text-[10px] font-bold rounded-full flex items-center justify-center">{{ $cartCount }}</span>
            @endif
        </a>
        <a href="{{ route('siswa.orders.create', $stand) }}" class="bg-neutral-950 text-white px-6 py-3 rounded-xl font-semibold text-[10px] uppercase tracking-widest hover:bg-yellow-400 hover:text-neutral-950 transition-all inline-flex items-center gap-2">
            <iconify-icon icon="solar:cart-plus-linear" style="font-size: 18px;"></iconify-icon>
            Pesan Langsung
        </a>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($menus as $menu)
    <div class="group bg-white border border-neutral-100 rounded-[2.5rem] overflow-hidden hover:shadow-2xl hover:shadow-neutral-200/50 transition-all duration-500 {{ $menu->status !== 'available' ? 'opacity-60' : '' }}">
        <div class="h-48 overflow-hidden relative">
            @if($menu->photo)
                <img src="{{ asset('storage/' . $menu->photo) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="{{ $menu->name }}">
            @else
                <div class="w-full h-full bg-neutral-100 flex items-center justify-center">
                    <iconify-icon icon="solar:gallery-minimalistic-linear" class="text-neutral-300" style="font-size: 48px;"></iconify-icon>
                </div>
            @endif
            @if($menu->status === 'available')
                <div class="absolute top-4 left-4">
                    <span class="px-3 py-1 rounded-full bg-green-500/90 backdrop-blur-md text-white text-[9px] font-bold uppercase tracking-widest">Tersedia</span>
                </div>
            @else
                <div class="absolute inset-0 bg-neutral-900/40 flex items-center justify-center">
                    <span class="px-4 py-2 rounded-xl bg-white text-[10px] font-bold uppercase tracking-widest">Habis</span>
                </div>
            @endif
        </div>
        <div class="p-6">
            <div class="flex justify-between items-start mb-1">
                <h3 class="font-semibold tracking-tight {{ $menu->status !== 'available' ? 'text-neutral-400 line-through' : 'text-neutral-950' }}">{{ $menu->name }}</h3>
                <span class="text-sm font-bold {{ $menu->status !== 'available' ? 'text-neutral-400' : 'text-neutral-950' }} tracking-tighter">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
            </div>
            @php
                $catStyles = ['makanan' => 'bg-orange-50 text-orange-600', 'minuman' => 'bg-blue-50 text-blue-600', 'snack' => 'bg-purple-50 text-purple-600'];
                $catIcons = ['makanan' => '🍱', 'minuman' => '🥤', 'snack' => '🍿'];
            @endphp
            <span class="inline-block px-2 py-0.5 rounded-lg {{ $catStyles[$menu->category] ?? 'bg-neutral-50 text-neutral-500' }} font-bold uppercase mb-1" style="font-size:9px; letter-spacing:0.08em;">
                {{ $catIcons[$menu->category] ?? '' }} {{ ucfirst($menu->category ?? 'makanan') }}
            </span>
            @if($menu->description)
                <p class="text-xs text-neutral-400 mb-0 line-clamp-2">{{ $menu->description }}</p>
            @endif
            <div class="flex items-center justify-between mt-3">
                <div class="flex items-center gap-2">
                    <iconify-icon icon="solar:shop-2-linear" class="text-yellow-500"></iconify-icon>
                    <span class="text-[10px] font-medium text-neutral-400">{{ $stand->name }}</span>
                </div>
                @if($menu->status === 'available')
                <button onclick="addToCart({{ $menu->id }}, this)" class="w-10 h-10 rounded-xl bg-neutral-950 text-white flex items-center justify-center hover:bg-yellow-400 hover:text-neutral-950 transition-all">
                    <iconify-icon icon="solar:add-circle-linear" style="font-size: 20px;"></iconify-icon>
                </button>
                @else
                <div class="w-10 h-10 rounded-xl bg-neutral-100 text-neutral-400 flex items-center justify-center cursor-not-allowed">
                    <iconify-icon icon="solar:add-circle-linear" style="font-size: 20px;"></iconify-icon>
                </div>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full">
        <div class="bg-white border border-neutral-100 rounded-[2.5rem] p-12 text-center">
            <iconify-icon icon="solar:box-minimalistic-linear" class="text-neutral-300 mb-4" style="font-size: 48px;"></iconify-icon>
            <p class="text-sm text-neutral-500">Belum ada menu di stand ini.</p>
        </div>
    </div>
    @endforelse
</div>

@if($menus->hasPages())
<div class="mt-8 flex justify-center">
    {{ $menus->links() }}
</div>
@endif
@endsection
