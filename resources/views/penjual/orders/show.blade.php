@extends('layouts.penjual')
@section('title', 'Detail Pesanan')
@section('page-title', 'Pesanan #' . $order->order_code)

@section('header-actions')
<a href="{{ route('penjual.orders.index') }}" class="px-5 py-3 rounded-2xl border border-neutral-200 text-neutral-500 text-xs font-bold uppercase tracking-widest hover:bg-neutral-50 transition-all no-underline flex items-center gap-2">
    <iconify-icon icon="solar:arrow-left-linear" style="font-size:16px;"></iconify-icon> Kembali
</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    {{-- Order Items --}}
    <div class="lg:col-span-8">
        <div class="bg-white border border-neutral-200/60 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-neutral-100">
                <h3 class="text-sm font-semibold tracking-tight mb-0 flex items-center gap-2">
                    <iconify-icon icon="solar:bag-4-linear" class="text-neutral-400" style="font-size:18px;"></iconify-icon> Item Pesanan
                </h3>
            </div>

            <div class="divide-y divide-neutral-50">
                @foreach($order->orderItems as $item)
                <div class="px-5 py-3.5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-neutral-50 flex items-center justify-center flex-shrink-0 border border-neutral-100">
                        @if($item->menu->photo)
                            <img src="{{ asset('storage/' . $item->menu->photo) }}" class="w-full h-full rounded-xl object-cover" alt="">
                        @else
                            <iconify-icon icon="solar:plate-linear" class="text-neutral-300" style="font-size:20px;"></iconify-icon>
                        @endif
                    </div>
                    <div class="flex-1">
                        <h4 class="text-sm font-semibold mb-0">{{ $item->menu->name }}</h4>
                        <span class="text-xs text-neutral-400">{{ $item->quantity }}x @ Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                    </div>
                    <span class="text-sm font-semibold text-neutral-950">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                </div>
                @endforeach
            </div>

            {{-- Total --}}
            <div class="px-5 py-4 bg-neutral-950 flex justify-between items-center">
                <span class="text-xs font-bold text-neutral-400 uppercase tracking-widest">Total Pembayaran</span>
                <span class="text-xl font-semibold text-white tracking-tighter">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    {{-- Sidebar Info --}}
    <div class="lg:col-span-4 space-y-6">
        {{-- Order Info --}}
        <div class="bg-white border border-neutral-200/60 rounded-2xl p-5">
            <h3 class="text-sm font-semibold tracking-tight mb-4 flex items-center gap-2">
                <iconify-icon icon="solar:info-circle-linear" class="text-neutral-400" style="font-size:18px;"></iconify-icon> Info Pesanan
            </h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-xs text-neutral-400 font-medium">Siswa</span>
                    <span class="text-xs font-semibold text-neutral-950">{{ $order->user->name }}</span>
                </div>
                <div class="h-px bg-neutral-50"></div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-neutral-400 font-medium">Pengambilan</span>
                    <span class="text-xs font-semibold text-neutral-950">{{ $order->pickup_session === 'istirahat_1' ? 'Istirahat 1' : 'Istirahat 2' }}</span>
                </div>
                <div class="h-px bg-neutral-50"></div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-neutral-400 font-medium">Pembayaran</span>
                    <span class="text-xs font-semibold">
                        {{ ucfirst($order->payment_method) }}
                        @if($order->payment_status === 'paid')
                            <span class="inline-block ml-1 px-2 py-0.5 rounded-md bg-green-50 text-green-600 font-bold uppercase" style="font-size:9px;">Paid</span>
                        @elseif($order->payment_status === 'refunded')
                            <span class="inline-block ml-1 px-2 py-0.5 rounded-md bg-red-50 text-red-600 font-bold uppercase" style="font-size:9px;">Refunded</span>
                        @else
                            <span class="inline-block ml-1 px-2 py-0.5 rounded-md bg-yellow-50 text-yellow-600 font-bold uppercase" style="font-size:9px;">Pending</span>
                        @endif
                    </span>
                </div>
                <div class="h-px bg-neutral-50"></div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-neutral-400 font-medium">Status</span>
                    @php
                        $statusStyles = [
                            'menunggu' => 'bg-yellow-50 text-yellow-700',
                            'diproses' => 'bg-blue-50 text-blue-700',
                            'siap' => 'bg-green-50 text-green-700',
                            'selesai' => 'bg-neutral-100 text-neutral-500',
                            'dibatalkan' => 'bg-red-50 text-red-600',
                        ];
                    @endphp
                    <span class="px-2.5 py-0.5 rounded-md {{ $statusStyles[$order->order_status] ?? 'bg-neutral-100 text-neutral-500' }} font-bold uppercase" style="font-size:9px; letter-spacing:0.1em;">
                        {{ ucfirst($order->order_status) }}
                    </span>
                </div>
                <div class="h-px bg-neutral-50"></div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-neutral-400 font-medium">Waktu</span>
                    <span class="text-xs font-semibold text-neutral-950">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>

        {{-- Update Status --}}
        @if(!in_array($order->order_status, ['selesai', 'dibatalkan']))
        <div class="bg-white border border-neutral-200/60 rounded-2xl p-5">
            <h3 class="text-sm font-semibold tracking-tight mb-4 flex items-center gap-2">
                <iconify-icon icon="solar:refresh-circle-linear" class="text-neutral-400" style="font-size:18px;"></iconify-icon> Update Status
            </h3>
            @php
                $nextStatus = ['menunggu' => 'diproses', 'diproses' => 'siap', 'siap' => 'selesai'];
                $next = $nextStatus[$order->order_status] ?? null;
                $nextLabels = ['diproses' => 'Proses Pesanan', 'siap' => 'Tandai Siap', 'selesai' => 'Selesaikan'];
                $nextIcons = ['diproses' => 'solar:refresh-circle-linear', 'siap' => 'solar:check-circle-linear', 'selesai' => 'solar:verified-check-linear'];
            @endphp
            @if($next)
            <form action="{{ route('penjual.orders.updateStatus', $order) }}" method="POST">
                @csrf @method('PATCH')
                <input type="hidden" name="order_status" value="{{ $next }}">
                <button type="submit" onclick="event.preventDefault(); showConfirm('Update status ke {{ ucfirst($next) }}?', () => this.closest('form').submit())"
                    class="w-full bg-neutral-950 text-white py-2.5 rounded-xl font-semibold text-xs uppercase tracking-widest hover:bg-yellow-400 hover:text-neutral-950 transition-all shadow-lg shadow-neutral-950/10 flex items-center justify-center gap-2">
                    <iconify-icon icon="{{ $nextIcons[$next] }}" style="font-size:18px;"></iconify-icon> {{ $nextLabels[$next] }}
                </button>
            </form>
            @endif
        </div>
        @endif

        {{-- Reject Order (only when menunggu) --}}
        @if($order->order_status === 'menunggu')
        <div class="bg-red-50 border border-red-200 rounded-2xl p-5">
            <h3 class="text-sm font-semibold tracking-tight mb-2 flex items-center gap-2 text-red-800">
                <iconify-icon icon="solar:close-circle-linear" class="text-red-600" style="font-size:18px;"></iconify-icon> Tolak Pesanan
            </h3>
            <p class="text-xs text-red-700 mb-4">Tolak pesanan ini. {{ $order->payment_method === 'saldo' ? 'Saldo siswa akan dikembalikan otomatis.' : '' }}</p>
            <form action="{{ route('penjual.orders.reject', $order) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" onclick="event.preventDefault(); showConfirm('Yakin ingin menolak pesanan ini? Saldo siswa akan dikembalikan jika pembayaran via saldo.', () => this.closest(\'form\').submit(), { okLabel: \'Ya, Tolak\', okClass: \'bg-red-500 text-white hover:bg-red-600\' })"
                    class="w-full bg-red-500 text-white py-2.5 rounded-xl font-semibold text-xs uppercase tracking-widest hover:bg-red-600 transition-all shadow-lg shadow-red-500/10 flex items-center justify-center gap-2">
                    <iconify-icon icon="solar:close-circle-linear" style="font-size:18px;"></iconify-icon> Tolak Pesanan
                </button>
            </form>
        </div>
        @endif

        {{-- Notes --}}
        @if($order->notes)
        <div class="bg-white border border-neutral-200/60 rounded-2xl p-5">
            <h3 class="text-sm font-semibold tracking-tight mb-3 flex items-center gap-2">
                <iconify-icon icon="solar:notes-linear" class="text-neutral-400" style="font-size:18px;"></iconify-icon> Catatan Siswa
            </h3>
            <p class="text-sm text-neutral-600 leading-relaxed bg-neutral-50 rounded-xl p-3">{{ $order->notes }}</p>
        </div>
        @endif

        {{-- Confirm Cash Payment --}}
        @if($order->payment_method === 'cash' && $order->payment_status === 'pending')
        <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-5">
            <h3 class="text-sm font-semibold tracking-tight mb-2 flex items-center gap-2 text-yellow-800">
                <iconify-icon icon="solar:wallet-linear" class="text-yellow-600" style="font-size:18px;"></iconify-icon> Konfirmasi Cash
            </h3>
            <p class="text-xs text-yellow-700 mb-4">Siswa belum membayar. Konfirmasi setelah menerima pembayaran tunai.</p>
            <form action="{{ route('penjual.orders.confirmPayment', $order) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" onclick="event.preventDefault(); showConfirm('Konfirmasi pembayaran cash sudah diterima?', () => this.closest(\'form\').submit(), { okLabel: \'Ya, Konfirmasi\', okClass: \'bg-yellow-400 text-neutral-950 hover:bg-yellow-500\' })"
                    class="w-full bg-yellow-400 text-neutral-950 py-2.5 rounded-xl font-semibold text-xs uppercase tracking-widest hover:scale-105 transition-all shadow-lg shadow-yellow-400/10 flex items-center justify-center gap-2">
                    <iconify-icon icon="solar:check-circle-linear" style="font-size:18px;"></iconify-icon> Cash Diterima
                </button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
