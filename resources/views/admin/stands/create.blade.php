@extends('layouts.admin')
@section('title', 'Tambah Stand')
@section('page-title', 'Tambah Stand Baru')

@section('content')
<div class="max-w-lg">
    <div class="bg-white border border-neutral-200/60 rounded-[2.5rem] p-8">
        <form action="{{ route('admin.stands.store') }}" method="POST">
            @csrf
            <div class="mb-6">
                <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Nama Stand</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full px-5 py-3.5 rounded-2xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-red-400 focus:ring-2 focus:ring-red-400/20 transition-all placeholder:text-neutral-400 @error('name') !border-red-400 @enderror"
                    placeholder="Contoh: Stand Nasi Goreng" required autofocus>
                @error('name') <p class="text-xs text-red-500 mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.stands.index') }}" class="px-8 py-3.5 rounded-2xl border border-neutral-200 text-neutral-500 text-xs font-bold uppercase tracking-widest hover:bg-neutral-50 transition-all no-underline">Batal</a>
                <button type="submit" class="flex-1 bg-neutral-950 text-white py-3.5 rounded-2xl font-semibold text-xs uppercase tracking-widest hover:bg-red-500 transition-all flex items-center justify-center gap-2">
                    <iconify-icon icon="solar:check-circle-linear" style="font-size:18px;"></iconify-icon> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
