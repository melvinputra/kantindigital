@extends('layouts.admin')
@section('title', 'Kelola User')
@section('page-title', 'Kelola User')

@section('header-actions')
<a href="{{ route('admin.users.create') }}" class="bg-neutral-950 text-white px-6 py-3 rounded-xl font-semibold text-xs uppercase tracking-widest hover:bg-red-500 transition-all no-underline inline-flex items-center gap-2">
    <iconify-icon icon="solar:user-plus-linear" style="font-size:16px;"></iconify-icon> Tambah User
</a>
@endsection

@section('content')
{{-- Filter Bar --}}
<div class="bg-white border border-neutral-200/60 rounded-[2rem] p-5 mb-8">
    <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-neutral-400 font-bold uppercase mb-2" style="font-size:9px; letter-spacing:0.15em;">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau email..."
                class="px-4 py-2.5 rounded-xl border border-neutral-200 bg-neutral-50 text-sm focus:outline-none focus:border-red-400 transition-all">
        </div>
        <div>
            <label class="block text-neutral-400 font-bold uppercase mb-2" style="font-size:9px; letter-spacing:0.15em;">Role</label>
            <select name="role" class="px-4 py-2.5 rounded-xl border border-neutral-200 bg-neutral-50 text-sm focus:outline-none focus:border-red-400 transition-all">
                <option value="">Semua</option>
                <option value="siswa" {{ request('role') === 'siswa' ? 'selected' : '' }}>Siswa</option>
                <option value="penjual" {{ request('role') === 'penjual' ? 'selected' : '' }}>Penjual</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>
        <button type="submit" class="bg-neutral-950 text-white px-5 py-2.5 rounded-xl font-semibold text-xs uppercase tracking-widest hover:bg-red-500 transition-all flex items-center gap-2">
            <iconify-icon icon="solar:magnifer-linear" style="font-size:16px;"></iconify-icon> Filter
        </button>
    </form>
</div>

<div class="bg-white border border-neutral-200/60 rounded-[2rem] overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-neutral-100">
                    <th class="px-8 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">#</th>
                    <th class="px-4 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Nama</th>
                    <th class="px-4 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Email</th>
                    <th class="px-4 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Role</th>
                    <th class="px-4 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Stand</th>
                    <th class="px-4 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest text-right">Saldo</th>
                    <th class="px-6 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                @php
                    $roleColors = ['siswa' => 'bg-yellow-50 text-yellow-700', 'penjual' => 'bg-blue-50 text-blue-700', 'admin' => 'bg-red-50 text-red-600'];
                @endphp
                <tr class="border-b border-neutral-50 hover:bg-neutral-50/50">
                    <td class="px-8 py-4 text-sm text-neutral-400">{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
                    <td class="px-4 py-4 text-sm font-semibold">{{ $user->name }}</td>
                    <td class="px-4 py-4 text-sm text-neutral-500">{{ $user->email }}</td>
                    <td class="px-4 py-4"><span class="px-2.5 py-0.5 rounded-md {{ $roleColors[$user->role] ?? '' }} font-bold uppercase" style="font-size:9px; letter-spacing:0.1em;">{{ ucfirst($user->role) }}</span></td>
                    <td class="px-4 py-4 text-sm text-neutral-500">{{ $user->stand->name ?? '—' }}</td>
                    <td class="px-4 py-4 text-sm font-semibold text-right">Rp {{ number_format($user->balance, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="w-8 h-8 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center hover:bg-yellow-100 transition-all no-underline">
                                <iconify-icon icon="solar:pen-linear" style="font-size:14px;"></iconify-icon>
                            </a>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="event.preventDefault(); showConfirm('Hapus user {{ $user->name }}? Tindakan ini tidak dapat dibatalkan.', () => this.submit(), { okLabel: 'Ya, Hapus', okClass: 'bg-red-500 text-white hover:bg-red-600' })">
                                @csrf @method('DELETE')
                                <button class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-100 transition-all">
                                    <iconify-icon icon="solar:trash-bin-minimalistic-linear" style="font-size:14px;"></iconify-icon>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-8 py-8 text-center text-sm text-neutral-400">Belum ada user.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="px-8 py-4 border-t border-neutral-100">{{ $users->links() }}</div>
    @endif
</div>
@endsection
