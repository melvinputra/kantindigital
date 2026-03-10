@extends('layouts.siswa')
@section('title', 'Detail Pesanan')

@section('content')
<div class="mb-8">
    <a href="{{ route('siswa.orders.index') }}" class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest hover:text-neutral-950 transition-all inline-flex items-center gap-1 mb-2">
        <iconify-icon icon="solar:arrow-left-linear" style="font-size: 14px;"></iconify-icon> Kembali ke Riwayat
    </a>
    <h1 class="text-3xl font-semibold tracking-tighter text-neutral-950">Pesanan #{{ $order->order_code }}</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    {{-- Items Table --}}
    <div class="lg:col-span-8">
        <div class="bg-white border border-neutral-100 rounded-[2.5rem] overflow-hidden shadow-sm">
            <div class="px-8 py-5 border-b border-neutral-100">
                <h3 class="text-sm font-semibold tracking-tight text-neutral-950">Item Pesanan</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-neutral-100">
                            <th class="px-8 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Menu</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Harga</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Qty</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                        <tr class="border-b border-neutral-50">
                            <td class="px-8 py-4 text-sm font-medium text-neutral-950">{{ $item->menu->name }}</td>
                            <td class="px-6 py-4 text-sm text-neutral-500">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-sm text-neutral-500">{{ $item->quantity }}</td>
                            <td class="px-6 py-4 text-sm font-semibold text-neutral-950 text-right">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-yellow-50/50">
                            <td colspan="3" class="px-8 py-4 text-sm font-bold text-neutral-950 text-right">Total:</td>
                            <td class="px-6 py-4 text-lg font-bold text-neutral-950 text-right tracking-tighter">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- Info Card --}}
    <div class="lg:col-span-4">
        <div class="bg-white border border-neutral-100 rounded-[2.5rem] p-8 shadow-sm">
            <h3 class="text-sm font-semibold tracking-tight text-neutral-950 mb-6 flex items-center justify-between">
                Info Pesanan
                <iconify-icon icon="solar:document-text-linear" class="text-neutral-300" style="font-size: 20px;"></iconify-icon>
            </h3>
            <div class="space-y-4">
                <div>
                    <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-1">Kode Pesanan</span>
                    <span class="text-sm font-semibold text-neutral-950 font-mono">{{ $order->order_code }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-1">Stand</span>
                    <span class="text-sm font-semibold text-neutral-950">{{ $order->stand->name }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-1">Pengambilan</span>
                    <span class="text-sm font-semibold text-neutral-950">{{ $order->pickup_session === 'istirahat_1' ? 'Istirahat 1' : 'Istirahat 2' }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-1">Pembayaran</span>
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-semibold text-neutral-950">{{ ucfirst($order->payment_method) }}</span>
                        @if($order->payment_status === 'paid')
                            <span class="px-2 py-0.5 rounded-full bg-green-50 text-green-600 text-[9px] font-bold uppercase tracking-widest">Paid</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full bg-yellow-50 text-yellow-600 text-[9px] font-bold uppercase tracking-widest">{{ ucfirst($order->payment_status) }}</span>
                        @endif
                    </div>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-1">Status</span>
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
                </div>
                <div>
                    <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-1">Waktu Pesan</span>
                    <span class="text-sm text-neutral-700">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                </div>

                @if($order->notes)
                <div>
                    <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-1">Catatan</span>
                    <p class="text-sm text-neutral-700 bg-neutral-50 rounded-xl p-3 mb-0">{{ $order->notes }}</p>
                </div>
                @endif
            </div>

            {{-- Cancel Button --}}
            @if($order->order_status === 'menunggu')
            <div class="mt-6 pt-6 border-t border-neutral-100">
                <form action="{{ route('siswa.orders.cancel', $order) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" onclick="event.preventDefault(); showConfirm('Yakin ingin membatalkan pesanan ini?', () => this.closest(\'form\').submit(), { okLabel: \'Ya, Batalkan\', okClass: \'bg-red-500 text-white hover:bg-red-600\' })"
                        class="w-full bg-red-50 text-red-600 py-3.5 rounded-xl font-semibold text-[10px] uppercase tracking-widest hover:bg-red-500 hover:text-white transition-all border border-red-200 flex items-center justify-center gap-2">
                        <iconify-icon icon="solar:close-circle-linear" style="font-size: 16px;"></iconify-icon>
                        Batalkan Pesanan
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
