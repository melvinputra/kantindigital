@extends('layouts.siswa')
@section('title', 'Canteen Pay')

@section('content')
<div class="mb-8">
    <span class="text-[10px] font-bold text-yellow-500 uppercase tracking-[0.2em] block mb-2">Canteen Pay</span>
    <h1 class="text-3xl font-semibold tracking-tighter text-neutral-950">Saldo & Transaksi</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-10">
    {{-- Balance Card --}}
    <div class="lg:col-span-5">
        <div class="bg-neutral-950 rounded-[2.5rem] p-8 text-white relative overflow-hidden group h-full">
            <div class="absolute -bottom-8 -right-8 opacity-10 group-hover:scale-110 transition-transform duration-700 rotate-12">
                <iconify-icon icon="solar:wallet-money-linear" style="font-size: 180px;"></iconify-icon>
            </div>
            <div class="relative z-10">
                <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-1">Saldo Anda</span>
                <h2 class="text-4xl font-semibold tracking-tighter mb-4">Rp {{ number_format($user->balance, 0, ',', '.') }}</h2>
                <p class="text-sm text-neutral-400">{{ $user->name }}</p>
            </div>
        </div>
    </div>

    {{-- Top Up Card --}}
    <div class="lg:col-span-7">
        <div class="bg-white border border-neutral-100 rounded-[2.5rem] p-8 shadow-sm h-full">
            <h3 class="text-sm font-semibold tracking-tight text-neutral-950 mb-6 flex items-center gap-2">
                <iconify-icon icon="solar:add-circle-linear" style="font-size: 18px;" class="text-yellow-500"></iconify-icon>
                Top Up Saldo
            </h3>
            <form action="{{ route('siswa.wallet.topup') }}" method="POST">
                @csrf
                <div class="flex items-center gap-3 mb-4">
                    <span class="text-sm font-semibold text-neutral-400">Rp</span>
                    <input type="number" name="amount" placeholder="Nominal top up" min="1000" max="1000000" required
                        class="flex-1 bg-neutral-50 border border-neutral-200 rounded-xl px-4 py-3 text-lg font-semibold text-neutral-950 focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 transition-all">
                </div>
                @error('amount')
                    <p class="text-red-500 text-xs mb-3">{{ $message }}</p>
                @enderror
                <div class="flex flex-wrap gap-2 mb-6">
                    @foreach([10000, 20000, 50000, 100000] as $nominal)
                    <button type="button" class="quick-topup px-4 py-2 rounded-xl bg-neutral-50 border border-neutral-200 text-[10px] font-bold text-neutral-500 uppercase tracking-widest hover:border-yellow-400 hover:text-neutral-950 transition-all" data-amount="{{ $nominal }}">
                        Rp {{ number_format($nominal, 0, ',', '.') }}
                    </button>
                    @endforeach
                </div>
                <button type="submit" class="bg-neutral-950 text-white px-8 py-3 rounded-xl font-semibold text-[10px] uppercase tracking-widest hover:bg-yellow-400 hover:text-neutral-950 transition-all inline-flex items-center gap-2">
                    <iconify-icon icon="solar:add-circle-linear" style="font-size: 18px;"></iconify-icon>
                    Ajukan Top Up
                </button>
                <p class="text-[10px] text-neutral-400 mt-3">
                    <iconify-icon icon="solar:info-circle-linear" style="font-size: 12px;" class="align-middle"></iconify-icon>
                    Saldo akan masuk setelah disetujui admin
                </p>
            </form>
        </div>
    </div>
</div>



{{-- Transaction History --}}
<div class="bg-white border border-neutral-100 rounded-[2.5rem] overflow-hidden shadow-sm">
    <div class="px-8 py-5 border-b border-neutral-100">
        <h3 class="text-sm font-semibold tracking-tight text-neutral-950">Riwayat Transaksi</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-neutral-100">
                    <th class="px-8 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Tipe</th>
                    <th class="px-6 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Nominal</th>
                    <th class="px-6 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Metode</th>
                    <th class="px-6 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Status</th>
                    <th class="px-6 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                <tr class="border-b border-neutral-50 hover:bg-neutral-50/50 transition-colors">
                    <td class="px-8 py-4">
                        @if($trx->type === 'topup')
                            <span class="px-3 py-1 rounded-full bg-green-50 text-green-600 text-[10px] font-bold uppercase tracking-widest inline-flex items-center gap-1">
                                <iconify-icon icon="solar:arrow-down-linear" style="font-size: 12px;"></iconify-icon> Top Up
                            </span>
                        @elseif($trx->type === 'transfer_in')
                            <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-[10px] font-bold uppercase tracking-widest inline-flex items-center gap-1">
                                <iconify-icon icon="solar:arrow-down-linear" style="font-size: 12px;"></iconify-icon> Transfer Masuk
                            </span>
                        @elseif($trx->type === 'transfer_out')
                            <span class="px-3 py-1 rounded-full bg-orange-50 text-orange-600 text-[10px] font-bold uppercase tracking-widest inline-flex items-center gap-1">
                                <iconify-icon icon="solar:arrow-up-linear" style="font-size: 12px;"></iconify-icon> Transfer Keluar
                            </span>
                        @elseif($trx->type === 'refund')
                            <span class="px-3 py-1 rounded-full bg-yellow-50 text-yellow-600 text-[10px] font-bold uppercase tracking-widest inline-flex items-center gap-1">
                                <iconify-icon icon="solar:undo-left-linear" style="font-size: 12px;"></iconify-icon> Refund
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-red-50 text-red-500 text-[10px] font-bold uppercase tracking-widest inline-flex items-center gap-1">
                                <iconify-icon icon="solar:arrow-up-linear" style="font-size: 12px;"></iconify-icon> Payment
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm font-bold {{ in_array($trx->type, ['topup', 'transfer_in', 'refund']) ? 'text-green-600' : 'text-red-500' }} tracking-tight">
                        {{ in_array($trx->type, ['topup', 'transfer_in', 'refund']) ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                        @if($trx->relatedUser)
                            <span class="block text-[10px] font-normal text-neutral-400 mt-0.5">
                                {{ $trx->type === 'transfer_out' ? 'ke' : 'dari' }} {{ $trx->relatedUser->name }}
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-neutral-500">{{ ucfirst($trx->method) }}</td>
                    <td class="px-6 py-4">
                        @if($trx->status === 'success')
                            <span class="px-3 py-1 rounded-full bg-green-50 text-green-600 text-[10px] font-bold uppercase tracking-widest">Berhasil</span>
                        @elseif($trx->status === 'pending')
                            <span class="px-3 py-1 rounded-full bg-yellow-50 text-yellow-600 text-[10px] font-bold uppercase tracking-widest">Menunggu</span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-red-50 text-red-500 text-[10px] font-bold uppercase tracking-widest">Ditolak</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-[11px] text-neutral-400">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <iconify-icon icon="solar:box-minimalistic-linear" class="text-neutral-300 mb-3" style="font-size: 40px;"></iconify-icon>
                        <p class="text-sm text-neutral-400">Belum ada transaksi.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($transactions->hasPages())
<div class="mt-6 flex justify-center">
    {{ $transactions->links() }}
</div>
@endif

@push('scripts')
<script>
document.querySelectorAll('.quick-topup').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelector('input[name="amount"]').value = btn.dataset.amount;
    });
});
</script>
@endpush
@endsection
