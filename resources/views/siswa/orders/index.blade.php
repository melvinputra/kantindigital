@extends('layouts.siswa')
@section('title', 'Riwayat Pesanan')

@section('content')
<div class="mb-8">
    <span class="text-[10px] font-bold text-yellow-500 uppercase tracking-[0.2em] block mb-2">Pesanan</span>
    <h1 class="text-3xl font-semibold tracking-tighter text-neutral-950">Riwayat Pesanan</h1>
</div>

<div class="bg-white border border-neutral-100 rounded-[2.5rem] overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-neutral-100">
                    <th class="px-6 py-4 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Kode</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Stand</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Total</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Pembayaran</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Status</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Tanggal</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr class="border-b border-neutral-50 hover:bg-neutral-50/50 transition-colors">
                    <td class="px-6 py-4 text-sm font-semibold text-neutral-950 font-mono">{{ $order->order_code }}</td>
                    <td class="px-6 py-4 text-sm text-neutral-700">{{ $order->stand->name }}</td>
                    <td class="px-6 py-4 text-sm font-semibold text-neutral-950 tracking-tight">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        @if($order->payment_status === 'paid')
                            <span class="px-3 py-1 rounded-full bg-green-50 text-green-600 text-[10px] font-bold uppercase tracking-widest">Paid</span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-yellow-50 text-yellow-600 text-[10px] font-bold uppercase tracking-widest">{{ ucfirst($order->payment_status) }}</span>
                        @endif
                        <span class="block text-[10px] text-neutral-400 mt-1">{{ ucfirst($order->payment_method) }}</span>
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $statusStyles = [
                                'menunggu' => 'bg-yellow-50 text-yellow-600',
                                'diproses' => 'bg-blue-50 text-blue-600',
                                'siap'     => 'bg-green-50 text-green-600',
                                'selesai'  => 'bg-neutral-100 text-neutral-500',
                                'dibatalkan' => 'bg-red-50 text-red-600',
                            ];
                        @endphp
                        <span class="px-3 py-1 rounded-full {{ $statusStyles[$order->order_status] ?? 'bg-neutral-100 text-neutral-500' }} text-[10px] font-bold uppercase tracking-widest">
                            {{ ucfirst($order->order_status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-[11px] text-neutral-400">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('siswa.orders.show', $order) }}" class="bg-neutral-50 hover:bg-neutral-100 text-neutral-950 px-4 py-2 rounded-xl font-semibold text-[10px] uppercase tracking-widest border border-neutral-200 transition-all inline-block">
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center">
                        <iconify-icon icon="solar:box-minimalistic-linear" class="text-neutral-300 mb-3" style="font-size: 40px;"></iconify-icon>
                        <p class="text-sm text-neutral-400">Belum ada pesanan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($orders->hasPages())
<div class="mt-6 flex justify-center">
    {{ $orders->links() }}
</div>
@endif
@endsection
