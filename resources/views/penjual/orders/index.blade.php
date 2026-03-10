@extends('layouts.penjual')
@section('title', 'Kelola Pesanan')
@section('page-title', 'Kelola Pesanan')

@section('content')
{{-- Filter Tabs --}}
<div class="flex gap-2 overflow-x-auto no-scrollbar mb-8">
    <a href="{{ route('penjual.orders.index') }}"
       class="px-5 py-3 rounded-2xl font-bold uppercase no-underline flex items-center gap-2 transition-all whitespace-nowrap {{ !request('status') ? 'bg-yellow-400 text-neutral-950 shadow-lg shadow-yellow-400/20' : 'bg-white border border-neutral-200 text-neutral-500 hover:border-neutral-950 hover:text-neutral-950' }}"
       style="font-size:11px; letter-spacing:0.1em;">
        <iconify-icon icon="solar:list-linear" style="font-size:16px;"></iconify-icon> Semua
    </a>
    @php
        $filterIcons = [
            'menunggu' => 'solar:clock-circle-linear',
            'diproses' => 'solar:refresh-circle-linear',
            'siap' => 'solar:check-circle-linear',
            'selesai' => 'solar:verified-check-linear',
            'dibatalkan' => 'solar:close-circle-linear'
        ];
    @endphp
    @foreach(['menunggu', 'diproses', 'siap', 'selesai', 'dibatalkan'] as $s)
    <a href="{{ route('penjual.orders.index', ['status' => $s]) }}"
       class="px-5 py-3 rounded-2xl font-bold uppercase no-underline flex items-center gap-2 transition-all whitespace-nowrap {{ request('status') === $s ? 'bg-yellow-400 text-neutral-950 shadow-lg shadow-yellow-400/20' : 'bg-white border border-neutral-200 text-neutral-500 hover:border-neutral-950 hover:text-neutral-950' }}"
       style="font-size:11px; letter-spacing:0.1em;">
        <iconify-icon icon="{{ $filterIcons[$s] }}" style="font-size:16px;"></iconify-icon> {{ ucfirst($s) }}
    </a>
    @endforeach
</div>

{{-- Orders List --}}
@if($orders->count())
<div class="space-y-4">
    @php
        $statusStyles = [
            'menunggu' => ['bg' => 'bg-yellow-50', 'text' => 'text-yellow-700', 'border' => 'border-yellow-200', 'dot' => 'bg-yellow-500'],
            'diproses' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-200', 'dot' => 'bg-blue-500'],
            'siap' => ['bg' => 'bg-green-50', 'text' => 'text-green-700', 'border' => 'border-green-200', 'dot' => 'bg-green-500'],
            'selesai' => ['bg' => 'bg-neutral-50', 'text' => 'text-neutral-500', 'border' => 'border-neutral-200', 'dot' => 'bg-neutral-400'],
            'dibatalkan' => ['bg' => 'bg-red-50', 'text' => 'text-red-600', 'border' => 'border-red-200', 'dot' => 'bg-red-500'],
        ];
    @endphp

    @foreach($orders as $order)
    @php $style = $statusStyles[$order->order_status] ?? $statusStyles['selesai']; @endphp
    <div class="bg-white border border-neutral-100 rounded-[2rem] p-6 hover:shadow-xl hover:shadow-neutral-200/30 transition-all duration-500 flex flex-wrap items-center gap-5">
        {{-- Pickup Time --}}
        <div class="w-14 h-14 rounded-2xl bg-neutral-50 flex flex-col items-center justify-center border border-neutral-100 flex-shrink-0">
            <span class="text-neutral-400 font-bold uppercase" style="font-size:9px; letter-spacing:-0.02em;">{{ $order->pickup_session === 'istirahat_1' ? 'IST 1' : 'IST 2' }}</span>
            <span class="text-sm font-bold text-neutral-950">{{ $order->created_at->format('H:i') }}</span>
        </div>

        {{-- Info --}}
        <div class="flex-1 min-w-[150px]">
            <div class="flex items-center gap-2 mb-1 flex-wrap">
                <h4 class="text-sm font-semibold tracking-tight mb-0">{{ $order->user->name }}</h4>
                <span class="px-2 py-0.5 rounded-md {{ $style['bg'] }} {{ $style['text'] }} font-bold uppercase" style="font-size:9px; letter-spacing:0.1em;">
                    {{ ucfirst($order->order_status) }}
                </span>
            </div>
            <p class="text-xs text-neutral-400 mb-0">{{ $order->order_code }}</p>
        </div>

        {{-- Payment --}}
        <div class="text-right">
            <span class="text-xs font-semibold block text-neutral-950">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            @if($order->payment_status === 'paid')
                <span class="text-green-500 font-medium italic" style="font-size:10px;">{{ ucfirst($order->payment_method) }} ✓</span>
            @else
                <span class="text-yellow-600 font-medium italic" style="font-size:10px;">{{ ucfirst($order->payment_method) }} — Pending</span>
            @endif
        </div>

        {{-- Action --}}
        <a href="{{ route('penjual.orders.show', $order) }}" class="bg-neutral-950 text-white no-underline px-5 py-3 rounded-xl font-semibold uppercase hover:bg-yellow-400 hover:text-neutral-950 transition-all flex-shrink-0" style="font-size:10px; letter-spacing:0.15em;">
            Detail
        </a>
    </div>
    @endforeach
</div>

<div class="mt-8">{{ $orders->links() }}</div>
@else
<div class="bg-neutral-50 border border-dashed border-neutral-200 rounded-[2rem] p-16 text-center">
    <div class="w-16 h-16 rounded-full bg-white mx-auto flex items-center justify-center mb-4 shadow-sm border border-neutral-100">
        <iconify-icon icon="solar:bag-4-linear" class="text-neutral-300" style="font-size:32px;"></iconify-icon>
    </div>
    <h4 class="text-base font-semibold tracking-tight text-neutral-950 mb-1">Tidak Ada Pesanan</h4>
    <p class="text-xs text-neutral-400 mb-0">{{ request('status') ? 'Tidak ada pesanan dengan status "'.ucfirst(request('status')).'\".' : 'Belum ada pesanan masuk.' }}</p>
</div>
@endif

<style>
.no-scrollbar::-webkit-scrollbar { display: none; }
.no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endsection
