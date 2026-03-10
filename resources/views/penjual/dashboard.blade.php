@extends('layouts.penjual')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
{{-- Bento Stats Grid --}}
<div class="grid grid-cols-1 md:grid-cols-12 gap-5 mb-10">
    {{-- Revenue Card --}}
    <div class="md:col-span-4 bg-neutral-950 rounded-[2.5rem] p-8 text-white relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-6 opacity-10 group-hover:scale-110 transition-transform duration-700">
            <iconify-icon icon="solar:card-transfer-linear" style="font-size: 120px;"></iconify-icon>
        </div>
        <span class="text-neutral-400 font-bold uppercase block mb-6" style="font-size:10px; letter-spacing:0.15em;">Pendapatan Hari Ini</span>
        <div class="flex items-end gap-2 mb-2">
            <span class="text-3xl font-semibold tracking-tighter">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</span>
        </div>
        <p class="text-neutral-500 font-medium" style="font-size:11px;">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>

    {{-- Small Stat Cards --}}
    <div class="md:col-span-8 grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white border border-neutral-200/60 rounded-[2.5rem] p-8 flex flex-col justify-between group hover:border-yellow-400/50 transition-all">
            <div class="w-10 h-10 rounded-xl bg-neutral-50 flex items-center justify-center text-neutral-950 mb-6 group-hover:bg-yellow-400 transition-colors">
                <iconify-icon icon="solar:bag-4-linear" style="font-size: 20px;"></iconify-icon>
            </div>
            <div>
                <span class="text-neutral-400 font-bold uppercase block mb-1" style="font-size:10px; letter-spacing:0.15em;">Pesanan Hari Ini</span>
                <h3 class="text-2xl font-semibold tracking-tight text-neutral-950">{{ $todayOrders }}</h3>
            </div>
        </div>

        <div class="bg-white border border-neutral-200/60 rounded-[2.5rem] p-8 flex flex-col justify-between group hover:border-yellow-400/50 transition-all">
            <div class="w-10 h-10 rounded-xl bg-neutral-50 flex items-center justify-center text-neutral-950 mb-6 group-hover:bg-yellow-400 transition-colors">
                <iconify-icon icon="solar:check-circle-linear" style="font-size: 20px;"></iconify-icon>
            </div>
            <div>
                <span class="text-neutral-400 font-bold uppercase block mb-1" style="font-size:10px; letter-spacing:0.15em;">Selesai Hari Ini</span>
                <h3 class="text-2xl font-semibold tracking-tight text-neutral-950">{{ $completedOrders }}</h3>
            </div>
        </div>

        <div class="bg-white border border-neutral-200/60 rounded-[2.5rem] p-8 flex flex-col justify-between group hover:border-yellow-400/50 transition-all">
            <div class="w-10 h-10 rounded-xl bg-neutral-50 flex items-center justify-center text-neutral-950 mb-6 group-hover:bg-yellow-400 transition-colors">
                <iconify-icon icon="solar:clock-circle-linear" style="font-size: 20px;"></iconify-icon>
            </div>
            <div>
                <span class="text-neutral-400 font-bold uppercase block mb-1" style="font-size:10px; letter-spacing:0.15em;">Menunggu</span>
                <h3 class="text-2xl font-semibold tracking-tight text-neutral-950">{{ $pendingOrders->count() }}</h3>
            </div>
        </div>
    </div>
</div>

{{-- Pending Orders --}}
<div class="flex items-center justify-between mb-6">
    <h2 class="text-xl font-semibold tracking-tight flex items-center gap-3 mb-0">
        Pesanan Menunggu
        @if($pendingOrders->isNotEmpty())
            <span class="bg-yellow-400 text-neutral-950 font-bold px-2.5 py-0.5 rounded-full" style="font-size:10px;">{{ $pendingOrders->count() }}</span>
        @endif
    </h2>
    <a href="{{ route('penjual.orders.index') }}" class="text-neutral-400 hover:text-neutral-950 no-underline uppercase font-bold transition-colors" style="font-size:10px; letter-spacing:0.15em;">
        Lihat Semua <iconify-icon icon="solar:arrow-right-linear" class="align-middle"></iconify-icon>
    </a>
</div>

@if($pendingOrders->isNotEmpty())
<div class="space-y-4">
    @foreach($pendingOrders as $order)
    <div class="bg-white border border-neutral-100 rounded-[2rem] p-6 hover:shadow-xl hover:shadow-neutral-200/30 transition-all duration-500 flex flex-wrap items-center gap-5">
        {{-- Pickup Time --}}
        <div class="w-14 h-14 rounded-2xl bg-neutral-50 flex flex-col items-center justify-center border border-neutral-100 flex-shrink-0">
            <span class="text-neutral-400 font-bold uppercase" style="font-size:9px; letter-spacing:-0.02em;">{{ $order->pickup_session === 'istirahat_1' ? 'IST 1' : 'IST 2' }}</span>
            <span class="text-sm font-bold text-neutral-950">{{ $order->created_at->format('H:i') }}</span>
        </div>

        {{-- Order Info --}}
        <div class="flex-1 min-w-[180px]">
            <div class="flex items-center gap-2 mb-1 flex-wrap">
                <h4 class="text-sm font-semibold tracking-tight mb-0">{{ $order->user->name }}</h4>
                <span class="px-2 py-0.5 rounded-md text-blue-600 font-bold uppercase" style="font-size:9px; letter-spacing:0.1em; background:#eff6ff;">{{ $order->order_code }}</span>
            </div>
            <p class="text-xs text-neutral-500 mb-0">
                @foreach($order->orderItems as $i => $item)
                    {{ $item->quantity }}x {{ $item->menu->name }}{{ !$loop->last ? ', ' : '' }}
                @endforeach
            </p>
        </div>

        {{-- Price & Payment --}}
        <div class="flex items-center gap-4">
            <div class="text-right">
                <span class="text-xs font-semibold block text-neutral-950">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                @if($order->payment_status === 'paid')
                    <span class="text-green-500 font-medium italic" style="font-size:10px;">Sudah Bayar</span>
                @else
                    <span class="text-yellow-600 font-medium italic" style="font-size:10px;">Bayar di Tempat</span>
                @endif
            </div>
            <a href="{{ route('penjual.orders.show', $order) }}" class="bg-neutral-950 text-white no-underline px-5 py-3 rounded-xl font-semibold uppercase hover:bg-yellow-400 hover:text-neutral-950 transition-all" style="font-size:10px; letter-spacing:0.15em;">
                Detail
            </a>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="bg-neutral-50 border border-dashed border-neutral-200 rounded-[2rem] p-12 text-center">
    <div class="w-16 h-16 rounded-full bg-white mx-auto flex items-center justify-center mb-4 shadow-sm border border-neutral-100">
        <iconify-icon icon="solar:check-circle-linear" class="text-green-400" style="font-size:32px;"></iconify-icon>
    </div>
    <h4 class="text-base font-semibold tracking-tight text-neutral-950 mb-1">Semua Beres!</h4>
    <p class="text-xs text-neutral-400">Tidak ada pesanan yang menunggu konfirmasi saat ini.</p>
</div>
@endif
@endsection
