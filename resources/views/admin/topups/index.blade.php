@extends('layouts.admin')
@section('title', 'Kelola Top Up')
@section('page-title', 'Kelola Top Up')

@section('header-actions')
    @if($pendingCount > 0)
        <span class="px-3 py-1.5 rounded-full bg-yellow-50 border border-yellow-200 text-yellow-700 text-[10px] font-bold uppercase tracking-widest">
            {{ $pendingCount }} Menunggu
        </span>
    @endif
@endsection

@section('content')
{{-- Filter Tabs --}}
<div class="flex items-center gap-2 mb-6">
    @php $currentStatus = request('status', 'pending'); @endphp
    <a href="{{ route('admin.topups.index', ['status' => 'pending']) }}" class="px-4 py-2 rounded-xl text-[10px] font-bold uppercase tracking-widest transition-all no-underline {{ $currentStatus === 'pending' ? 'bg-yellow-50 text-yellow-700 border border-yellow-200' : 'bg-neutral-50 text-neutral-400 border border-neutral-200 hover:text-neutral-950' }}">
        Menunggu
    </a>
    <a href="{{ route('admin.topups.index', ['status' => 'success']) }}" class="px-4 py-2 rounded-xl text-[10px] font-bold uppercase tracking-widest transition-all no-underline {{ $currentStatus === 'success' ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-neutral-50 text-neutral-400 border border-neutral-200 hover:text-neutral-950' }}">
        Disetujui
    </a>
    <a href="{{ route('admin.topups.index', ['status' => 'failed']) }}" class="px-4 py-2 rounded-xl text-[10px] font-bold uppercase tracking-widest transition-all no-underline {{ $currentStatus === 'failed' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-neutral-50 text-neutral-400 border border-neutral-200 hover:text-neutral-950' }}">
        Ditolak
    </a>
</div>

{{-- Table --}}
<div class="bg-white border border-neutral-100 rounded-[2rem] overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-neutral-100">
                    <th class="px-6 py-4 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Siswa</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Nominal</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Status</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Tanggal</th>
                    @if($currentStatus === 'pending')
                    <th class="px-6 py-4 text-[10px] font-bold text-neutral-400 uppercase tracking-widest text-right">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($topups as $topup)
                <tr class="border-b border-neutral-50 hover:bg-neutral-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div>
                            <span class="text-sm font-semibold text-neutral-950 block">{{ $topup->user->name }}</span>
                            <span class="text-[11px] text-neutral-400">{{ $topup->user->email }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-neutral-950 tracking-tight">
                        Rp {{ number_format($topup->amount, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4">
                        @if($topup->status === 'pending')
                            <span class="px-3 py-1 rounded-full bg-yellow-50 text-yellow-700 text-[10px] font-bold uppercase tracking-widest">Menunggu</span>
                        @elseif($topup->status === 'success')
                            <span class="px-3 py-1 rounded-full bg-green-50 text-green-600 text-[10px] font-bold uppercase tracking-widest">Disetujui</span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-red-50 text-red-500 text-[10px] font-bold uppercase tracking-widest">Ditolak</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-[11px] text-neutral-400">{{ $topup->created_at->format('d/m/Y H:i') }}</td>
                    @if($currentStatus === 'pending')
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <form action="{{ route('admin.topups.approve', $topup) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-xl bg-green-50 border border-green-200 text-green-700 text-[10px] font-bold uppercase tracking-widest hover:bg-green-100 transition-all inline-flex items-center gap-1">
                                    <iconify-icon icon="solar:check-circle-linear" style="font-size: 14px;"></iconify-icon> Setujui
                                </button>
                            </form>
                            <form action="{{ route('admin.topups.reject', $topup) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-xl bg-red-50 border border-red-200 text-red-500 text-[10px] font-bold uppercase tracking-widest hover:bg-red-100 transition-all inline-flex items-center gap-1">
                                    <iconify-icon icon="solar:close-circle-linear" style="font-size: 14px;"></iconify-icon> Tolak
                                </button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $currentStatus === 'pending' ? 5 : 4 }}" class="px-6 py-12 text-center">
                        <iconify-icon icon="solar:box-minimalistic-linear" class="text-neutral-300 mb-3" style="font-size: 40px;"></iconify-icon>
                        <p class="text-sm text-neutral-400">Tidak ada permintaan top up.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($topups->hasPages())
<div class="mt-6 flex justify-center">
    {{ $topups->links() }}
</div>
@endif
@endsection
