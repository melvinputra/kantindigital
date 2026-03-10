@extends('layouts.admin')
@section('title', 'Laporan Global')
@section('page-title', 'Laporan Global')

@section('content')
{{-- Filter --}}
<div class="bg-white border border-neutral-200/60 rounded-[2rem] p-6 mb-8">
    <form action="{{ route('admin.laporan.index') }}" method="GET" class="flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-neutral-400 font-bold uppercase mb-2" style="font-size:9px; letter-spacing:0.15em;">Tanggal Mulai</label>
            <input type="date" name="start_date" value="{{ $startDate }}"
                class="px-4 py-3 rounded-xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-red-400 transition-all">
        </div>
        <div>
            <label class="block text-neutral-400 font-bold uppercase mb-2" style="font-size:9px; letter-spacing:0.15em;">Tanggal Akhir</label>
            <input type="date" name="end_date" value="{{ $endDate }}"
                class="px-4 py-3 rounded-xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-red-400 transition-all">
        </div>
        <div>
            <label class="block text-neutral-400 font-bold uppercase mb-2" style="font-size:9px; letter-spacing:0.15em;">Stand</label>
            <select name="stand_id" class="px-4 py-3 rounded-xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-red-400 transition-all">
                <option value="">Semua Stand</option>
                @foreach($stands as $stand)
                <option value="{{ $stand->id }}" {{ $standId == $stand->id ? 'selected' : '' }}>{{ $stand->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-neutral-950 text-white px-6 py-3 rounded-xl font-semibold text-xs uppercase tracking-widest hover:bg-red-500 transition-all flex items-center gap-2">
            <iconify-icon icon="solar:magnifer-linear" style="font-size:16px;"></iconify-icon> Filter
        </button>
    </form>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
    <div class="bg-white border border-neutral-200/60 rounded-[2rem] p-6">
        <span class="text-neutral-400 font-bold uppercase block mb-1" style="font-size:9px; letter-spacing:0.15em;">Total Pesanan</span>
        <h3 class="text-2xl font-semibold tracking-tighter text-neutral-950 mb-0">{{ $totalOrders }}</h3>
    </div>
    <div class="bg-neutral-950 text-white rounded-[2rem] p-6">
        <span class="text-neutral-400 font-bold uppercase block mb-1" style="font-size:9px; letter-spacing:0.15em;">Total Pendapatan</span>
        <h3 class="text-2xl font-semibold tracking-tighter mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
    </div>
    <div class="bg-white border border-neutral-200/60 rounded-[2rem] p-6">
        <span class="text-neutral-400 font-bold uppercase block mb-1" style="font-size:9px; letter-spacing:0.15em;">Via Saldo</span>
        <h3 class="text-2xl font-semibold tracking-tighter text-neutral-950 mb-0">Rp {{ number_format($bySaldo, 0, ',', '.') }}</h3>
    </div>
    <div class="bg-white border border-neutral-200/60 rounded-[2rem] p-6">
        <span class="text-neutral-400 font-bold uppercase block mb-1" style="font-size:9px; letter-spacing:0.15em;">Via Cash</span>
        <h3 class="text-2xl font-semibold tracking-tighter text-neutral-950 mb-0">Rp {{ number_format($byCash, 0, ',', '.') }}</h3>
    </div>
</div>

{{-- Revenue by Stand --}}
@if($revenueByStand->count())
<div class="bg-white border border-neutral-200/60 rounded-[2rem] overflow-hidden mb-8">
    <div class="px-8 py-5 border-b border-neutral-100">
        <h3 class="text-sm font-semibold tracking-tight text-neutral-950 mb-0">Pendapatan per Stand</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-neutral-100">
                    <th class="px-8 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Stand</th>
                    <th class="px-4 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest text-right">Pesanan</th>
                    <th class="px-6 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest text-right">Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($revenueByStand as $data)
                <tr class="border-b border-neutral-50">
                    <td class="px-8 py-4 text-sm font-semibold">{{ $data['stand_name'] }}</td>
                    <td class="px-4 py-4 text-sm text-right">{{ $data['total_orders'] }}</td>
                    <td class="px-6 py-4 text-sm font-semibold text-right">Rp {{ number_format($data['total_revenue'], 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Orders Detail --}}
<div class="bg-white border border-neutral-200/60 rounded-[2rem] overflow-hidden">
    <div class="px-8 py-5 border-b border-neutral-100">
        <h3 class="text-sm font-semibold tracking-tight text-neutral-950 mb-0">Detail Pesanan</h3>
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
                    <th class="px-6 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                @php
                    $statusColors = ['menunggu' => 'bg-yellow-50 text-yellow-700', 'diproses' => 'bg-blue-50 text-blue-700', 'siap' => 'bg-green-50 text-green-700', 'selesai' => 'bg-neutral-100 text-neutral-500', 'dibatalkan' => 'bg-red-50 text-red-500'];
                @endphp
                <tr class="border-b border-neutral-50 hover:bg-neutral-50/50">
                    <td class="px-8 py-3 text-sm font-semibold">{{ $order->order_code }}</td>
                    <td class="px-4 py-3 text-sm">{{ $order->user->name }}</td>
                    <td class="px-4 py-3 text-sm text-neutral-500">{{ $order->stand->name }}</td>
                    <td class="px-4 py-3"><span class="px-2.5 py-0.5 rounded-md {{ $statusColors[$order->order_status] ?? '' }} font-bold uppercase" style="font-size:9px; letter-spacing:0.1em;">{{ ucfirst($order->order_status) }}</span></td>
                    <td class="px-4 py-3 text-sm font-semibold text-right">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td class="px-6 py-3 text-xs text-neutral-400">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-8 py-8 text-center text-sm text-neutral-400">Tidak ada data pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
