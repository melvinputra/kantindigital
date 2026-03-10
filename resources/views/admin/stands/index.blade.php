@extends('layouts.admin')
@section('title', 'Kelola Stand')
@section('page-title', 'Kelola Stand')

@section('header-actions')
<a href="{{ route('admin.stands.create') }}" class="bg-neutral-950 text-white px-6 py-3 rounded-xl font-semibold text-xs uppercase tracking-widest hover:bg-red-500 transition-all no-underline inline-flex items-center gap-2">
    <iconify-icon icon="solar:add-circle-linear" style="font-size:16px;"></iconify-icon> Tambah Stand
</a>
@endsection

@section('content')
<div class="bg-white border border-neutral-200/60 rounded-[2rem] overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-neutral-100">
                    <th class="px-8 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">#</th>
                    <th class="px-4 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Nama Stand</th>
                    <th class="px-4 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Jumlah Menu</th>
                    <th class="px-4 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Penjual</th>
                    <th class="px-4 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Dibuat</th>
                    <th class="px-6 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stands as $stand)
                <tr class="border-b border-neutral-50 hover:bg-neutral-50/50">
                    <td class="px-8 py-4 text-sm text-neutral-400">{{ $loop->iteration }}</td>
                    <td class="px-4 py-4 text-sm font-semibold">{{ $stand->name }}</td>
                    <td class="px-4 py-4 text-sm">{{ $stand->menus_count }} menu</td>
                    <td class="px-4 py-4 text-sm">{{ $stand->users_count }} user</td>
                    <td class="px-4 py-4 text-xs text-neutral-400">{{ $stand->created_at->format('d/m/Y') }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.stands.edit', $stand) }}" class="w-8 h-8 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center hover:bg-yellow-100 transition-all no-underline">
                                <iconify-icon icon="solar:pen-linear" style="font-size:14px;"></iconify-icon>
                            </a>
                            <form action="{{ route('admin.stands.destroy', $stand) }}" method="POST" onsubmit="event.preventDefault(); showConfirm('Hapus stand ini? Tindakan ini tidak dapat dibatalkan.', () => this.submit(), { okLabel: 'Ya, Hapus', okClass: 'bg-red-500 text-white hover:bg-red-600' })">
                                @csrf @method('DELETE')
                                <button class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-100 transition-all">
                                    <iconify-icon icon="solar:trash-bin-minimalistic-linear" style="font-size:14px;"></iconify-icon>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-8 py-8 text-center text-sm text-neutral-400">Belum ada stand.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($stands->hasPages())
    <div class="px-8 py-4 border-t border-neutral-100">{{ $stands->links() }}</div>
    @endif
</div>
@endsection
