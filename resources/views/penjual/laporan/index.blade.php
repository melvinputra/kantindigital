@extends('layouts.penjual')
@section('title', 'Laporan')
@section('page-title', 'Laporan Penjualan')

@section('content')
{{-- Filter & Export Bar --}}
<div class="bg-white border border-neutral-200/60 rounded-[2rem] p-6 mb-8">
    <form action="{{ route('penjual.laporan.index') }}" method="GET" class="flex flex-wrap items-end gap-3 mb-4">
        <div>
            <label class="block text-neutral-400 font-bold uppercase mb-2" style="font-size:9px; letter-spacing:0.15em;">Tanggal Mulai</label>
            <input type="date" name="start_date" value="{{ $startDate }}"
                class="px-4 py-3 rounded-xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/20 transition-all">
        </div>
        <div>
            <label class="block text-neutral-400 font-bold uppercase mb-2" style="font-size:9px; letter-spacing:0.15em;">Tanggal Akhir</label>
            <input type="date" name="end_date" value="{{ $endDate }}"
                class="px-4 py-3 rounded-xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/20 transition-all">
        </div>
        <button type="submit" class="bg-neutral-950 text-white px-6 py-3 rounded-xl font-semibold text-xs uppercase tracking-widest hover:bg-yellow-400 hover:text-neutral-950 transition-all flex items-center gap-2">
            <iconify-icon icon="solar:magnifer-linear" style="font-size:16px;"></iconify-icon> Filter
        </button>
    </form>
    <div class="flex flex-wrap gap-2">
        @php
            $today = now()->format('Y-m-d');
            $weekStart = now()->subDays(6)->format('Y-m-d');
            $monthStart = now()->subDays(29)->format('Y-m-d');
            $thisMonthStart = now()->startOfMonth()->format('Y-m-d');

            $activeBtn = null;
            if ($startDate === $today && $endDate === $today) $activeBtn = 'today';
            elseif ($startDate === $weekStart && $endDate === $today) $activeBtn = 'week';
            elseif ($startDate === $thisMonthStart && $endDate === $today) $activeBtn = 'thisMonth';

            $base = 'px-4 py-2 rounded-xl text-[10px] font-bold uppercase tracking-widest transition-all';
            $inactive = $base . ' bg-neutral-50 border border-neutral-200 text-neutral-500 hover:border-yellow-400 hover:text-neutral-950';
            $active   = $base . ' bg-yellow-400 border border-yellow-400 text-neutral-950';
        @endphp
        <button type="button" onclick="setQuickRange('today')" class="{{ $activeBtn === 'today' ? $active : $inactive }}">Hari Ini</button>
        <button type="button" onclick="setQuickRange('week')" class="{{ $activeBtn === 'week' ? $active : $inactive }}">7 Hari</button>
        <button type="button" onclick="setQuickRange('thisMonth')" class="{{ $activeBtn === 'thisMonth' ? $active : $inactive }}">Bulan Ini</button>
        <div class="ml-auto flex gap-2">
            <a href="{{ route('penjual.laporan.exportPdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="px-5 py-2 rounded-xl bg-red-50 text-red-600 font-semibold text-xs uppercase tracking-widest hover:bg-red-500 hover:text-white transition-all no-underline flex items-center gap-2 border border-red-100">
                <iconify-icon icon="solar:document-linear" style="font-size:16px;"></iconify-icon> PDF
            </a>
            <a href="{{ route('penjual.laporan.exportExcel', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="px-5 py-2 rounded-xl bg-green-50 text-green-600 font-semibold text-xs uppercase tracking-widest hover:bg-green-500 hover:text-white transition-all no-underline flex items-center gap-2 border border-green-100">
                <iconify-icon icon="solar:file-linear" style="font-size:16px;"></iconify-icon> Excel
            </a>
        </div>
    </div>
</div>

{{-- Stats Bento --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
    <div class="bg-white border border-neutral-200/60 rounded-[2rem] p-6 group hover:border-yellow-400/50 transition-all">
        <div class="w-10 h-10 rounded-xl bg-neutral-50 flex items-center justify-center mb-4 group-hover:bg-yellow-400 transition-colors">
            <iconify-icon icon="solar:bag-4-linear" class="text-neutral-700" style="font-size:20px;"></iconify-icon>
        </div>
        <span class="text-neutral-400 font-bold uppercase block mb-1" style="font-size:9px; letter-spacing:0.15em;">Total Pesanan</span>
        <h3 class="text-2xl font-semibold tracking-tighter text-neutral-950 mb-0">{{ $totalOrders }}</h3>
    </div>
    <div class="bg-neutral-950 text-white rounded-[2rem] p-6 relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-3 opacity-10 group-hover:scale-110 transition-transform duration-700">
            <iconify-icon icon="solar:card-transfer-linear" style="font-size:80px;"></iconify-icon>
        </div>
        <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center mb-4">
            <iconify-icon icon="solar:wallet-linear" style="font-size:20px;" class="text-yellow-400"></iconify-icon>
        </div>
        <span class="text-neutral-400 font-bold uppercase block mb-1" style="font-size:9px; letter-spacing:0.15em;">Total Pendapatan</span>
        <h3 class="text-2xl font-semibold tracking-tighter mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
    </div>
    <div class="bg-white border border-neutral-200/60 rounded-[2rem] p-6 group hover:border-yellow-400/50 transition-all">
        <div class="w-10 h-10 rounded-xl bg-neutral-50 flex items-center justify-center mb-4 group-hover:bg-blue-100 transition-colors">
            <iconify-icon icon="solar:smartphone-2-linear" class="text-blue-600" style="font-size:20px;"></iconify-icon>
        </div>
        <span class="text-neutral-400 font-bold uppercase block mb-1" style="font-size:9px; letter-spacing:0.15em;">Via Saldo</span>
        <h3 class="text-2xl font-semibold tracking-tighter text-neutral-950 mb-0">Rp {{ number_format($bySaldo, 0, ',', '.') }}</h3>
    </div>
    <div class="bg-white border border-neutral-200/60 rounded-[2rem] p-6 group hover:border-yellow-400/50 transition-all">
        <div class="w-10 h-10 rounded-xl bg-neutral-50 flex items-center justify-center mb-4 group-hover:bg-yellow-100 transition-colors">
            <iconify-icon icon="solar:banknote-linear" class="text-yellow-600" style="font-size:20px;"></iconify-icon>
        </div>
        <span class="text-neutral-400 font-bold uppercase block mb-1" style="font-size:9px; letter-spacing:0.15em;">Via Cash</span>
        <h3 class="text-2xl font-semibold tracking-tighter text-neutral-950 mb-0">Rp {{ number_format($byCash, 0, ',', '.') }}</h3>
    </div>
</div>

{{-- Orders Detail --}}
<div class="flex items-center justify-between mb-6">
    <h2 class="text-lg font-semibold tracking-tight mb-0 flex items-center gap-2">
        <iconify-icon icon="solar:list-linear" class="text-neutral-400" style="font-size:18px;"></iconify-icon>
        Detail Pesanan —
        @if($startDate === $endDate)
            {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }}
        @else
            {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}
        @endif
    </h2>
</div>

@if($orders->count())
<div class="space-y-3">
    @foreach($orders as $order)
    @php
        $statusStyles = [
            'menunggu' => 'bg-yellow-50 text-yellow-700',
            'diproses' => 'bg-blue-50 text-blue-700',
            'siap' => 'bg-green-50 text-green-700',
            'selesai' => 'bg-neutral-100 text-neutral-500',
        ];
    @endphp
    <div class="bg-white border border-neutral-100 rounded-2xl px-6 py-4 flex flex-wrap items-center gap-4">
        <div class="w-10 h-10 rounded-xl bg-neutral-50 flex items-center justify-center flex-shrink-0 border border-neutral-100">
            <span class="text-xs font-bold text-neutral-950">{{ $order->created_at->format('H:i') }}</span>
        </div>
        <div class="flex-1 min-w-[120px]">
            <span class="text-sm font-semibold block mb-0">{{ $order->order_code }}</span>
            <span class="text-xs text-neutral-400">{{ $order->user->name }}</span>
        </div>
        <span class="px-2.5 py-0.5 rounded-md {{ $statusStyles[$order->order_status] ?? 'bg-neutral-100 text-neutral-500' }} font-bold uppercase" style="font-size:9px; letter-spacing:0.1em;">
            {{ ucfirst($order->order_status) }}
        </span>
        <span class="text-xs text-neutral-400 font-medium uppercase">{{ ucfirst($order->payment_method) }}</span>
        <span class="text-sm font-semibold text-neutral-950 ml-auto">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
    </div>
    @endforeach
</div>
@else
<div class="bg-neutral-50 border border-dashed border-neutral-200 rounded-[2rem] p-12 text-center">
    <div class="w-16 h-16 rounded-full bg-white mx-auto flex items-center justify-center mb-4 shadow-sm border border-neutral-100">
        <iconify-icon icon="solar:chart-2-linear" class="text-neutral-300" style="font-size:32px;"></iconify-icon>
    </div>
    <h4 class="text-base font-semibold tracking-tight text-neutral-950 mb-1">Belum Ada Data</h4>
    <p class="text-xs text-neutral-400 mb-0">Tidak ada pesanan untuk periode yang dipilih.</p>
</div>
@endif

@push('scripts')
<script>
function setQuickRange(type) {
    const today = new Date();
    const endDate = today.toISOString().split('T')[0];
    let startDate = endDate;

    if (type === 'week') {
        const d = new Date(today);
        d.setDate(d.getDate() - 6);
        startDate = d.toISOString().split('T')[0];
    } else if (type === 'month') {
        const d = new Date(today);
        d.setDate(d.getDate() - 29);
        startDate = d.toISOString().split('T')[0];
    } else if (type === 'thisMonth') {
        startDate = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-01';
    }

    document.querySelector('input[name="start_date"]').value = startDate;
    document.querySelector('input[name="end_date"]').value = endDate;
    document.querySelector('input[name="start_date"]').closest('form').submit();
}
</script>
@endpush
@endsection
