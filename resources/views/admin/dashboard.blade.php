@extends('layouts.admin')
@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')
{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
    <div class="bg-white border border-neutral-200/60 rounded-[2rem] p-6 group hover:border-yellow-400/50 transition-all">
        <div class="w-10 h-10 rounded-xl bg-neutral-50 flex items-center justify-center mb-4 group-hover:bg-yellow-50 transition-colors">
            <iconify-icon icon="solar:users-group-rounded-linear" class="text-neutral-700" style="font-size:20px;"></iconify-icon>
        </div>
        <span class="text-neutral-400 font-bold uppercase block mb-1" style="font-size:9px; letter-spacing:0.15em;">Total User</span>
        <h3 class="text-2xl font-semibold tracking-tighter text-neutral-950 mb-0">{{ $totalUsers }}</h3>
        <p class="text-[10px] text-neutral-400 mt-1 mb-0">{{ $totalSiswa }} siswa · {{ $totalPenjual }} penjual</p>
    </div>
    <div class="bg-white border border-neutral-200/60 rounded-[2rem] p-6 group hover:border-yellow-400/50 transition-all">
        <div class="w-10 h-10 rounded-xl bg-neutral-50 flex items-center justify-center mb-4 group-hover:bg-yellow-100 transition-colors">
            <iconify-icon icon="solar:shop-linear" class="text-neutral-700" style="font-size:20px;"></iconify-icon>
        </div>
        <span class="text-neutral-400 font-bold uppercase block mb-1" style="font-size:9px; letter-spacing:0.15em;">Total Stand</span>
        <h3 class="text-2xl font-semibold tracking-tighter text-neutral-950 mb-0">{{ $totalStands }}</h3>
    </div>
    <div class="bg-white border border-neutral-200/60 rounded-[2rem] p-6 group hover:border-yellow-400/50 transition-all">
        <div class="w-10 h-10 rounded-xl bg-neutral-50 flex items-center justify-center mb-4 group-hover:bg-blue-100 transition-colors">
            <iconify-icon icon="solar:bag-4-linear" class="text-neutral-700" style="font-size:20px;"></iconify-icon>
        </div>
        <span class="text-neutral-400 font-bold uppercase block mb-1" style="font-size:9px; letter-spacing:0.15em;">Pesanan Hari Ini</span>
        <h3 class="text-2xl font-semibold tracking-tighter text-neutral-950 mb-0">{{ $todayOrders }}</h3>
    </div>
    <div class="bg-neutral-950 text-white rounded-[2rem] p-6 relative overflow-hidden">
        <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center mb-4">
            <iconify-icon icon="solar:wallet-linear" style="font-size:20px;" class="text-yellow-400"></iconify-icon>
        </div>
        <span class="text-neutral-400 font-bold uppercase block mb-1" style="font-size:9px; letter-spacing:0.15em;">Pendapatan Hari Ini</span>
        <h3 class="text-2xl font-semibold tracking-tighter mb-0">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h3>
    </div>
</div>

{{-- Recent Orders --}}
<div class="bg-white border border-neutral-200/60 rounded-[2rem] overflow-hidden">
    <div class="px-8 py-5 border-b border-neutral-100 flex items-center justify-between">
        <h3 class="text-sm font-semibold tracking-tight text-neutral-950 mb-0">Pesanan Terbaru</h3>
        <a href="{{ route('admin.laporan.index') }}" class="text-xs text-yellow-500 font-semibold no-underline hover:text-yellow-600 transition-colors">Lihat Semua →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-neutral-100">
                    <th class="px-8 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Kode</th>
                    <th class="px-4 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Siswa</th>
                    <th class="px-4 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Stand</th>
                    <th class="px-4 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Status</th>
                    <th class="px-4 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest text-right">Total</th>
                    <th class="px-6 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                @php
                    $statusColors = ['menunggu' => 'bg-yellow-50 text-yellow-700', 'diproses' => 'bg-blue-50 text-blue-700', 'siap' => 'bg-green-50 text-green-700', 'selesai' => 'bg-neutral-100 text-neutral-500', 'dibatalkan' => 'bg-red-50 text-red-500'];
                @endphp
                <tr class="border-b border-neutral-50 hover:bg-neutral-50/50">
                    <td class="px-8 py-3 text-sm font-semibold">{{ $order->order_code }}</td>
                    <td class="px-4 py-3 text-sm">{{ $order->user->name }}</td>
                    <td class="px-4 py-3 text-sm text-neutral-500">{{ $order->stand->name }}</td>
                    <td class="px-4 py-3"><span class="px-2.5 py-0.5 rounded-md {{ $statusColors[$order->order_status] ?? '' }} font-bold uppercase" style="font-size:9px; letter-spacing:0.1em;">{{ ucfirst($order->order_status) }}</span></td>
                    <td class="px-4 py-3 text-sm font-semibold text-right">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td class="px-6 py-3 text-xs text-neutral-400">{{ $order->created_at->format('d/m H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-8 py-8 text-center text-sm text-neutral-400">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
