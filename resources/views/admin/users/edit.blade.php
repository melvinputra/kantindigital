@extends('layouts.admin')
@section('title', 'Edit User')
@section('page-title', 'Edit User: ' . $user->name)

@section('content')
<div class="max-w-lg">
    <div class="bg-white border border-neutral-200/60 rounded-[2.5rem] p-8">
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-5">
                <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                    class="w-full px-5 py-3.5 rounded-2xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-red-400 focus:ring-2 focus:ring-red-400/20 transition-all @error('name') !border-red-400 @enderror"
                    required>
                @error('name') <p class="text-xs text-red-500 mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-5">
                <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                    class="w-full px-5 py-3.5 rounded-2xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-red-400 focus:ring-2 focus:ring-red-400/20 transition-all @error('email') !border-red-400 @enderror"
                    required>
                @error('email') <p class="text-xs text-red-500 mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-5">
                <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Password <span class="text-neutral-400 normal-case">(kosongkan jika tidak diubah)</span></label>
                <input type="password" name="password"
                    class="w-full px-5 py-3.5 rounded-2xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-red-400 focus:ring-2 focus:ring-red-400/20 transition-all @error('password') !border-red-400 @enderror">
                @error('password') <p class="text-xs text-red-500 mt-2">{{ $message }}</p> @enderror
            </div>
            <div class="mb-5">
                <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Role</label>
                <select name="role" class="w-full px-5 py-3.5 rounded-2xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-red-400 transition-all" required>
                    <option value="siswa" {{ old('role', $user->role) === 'siswa' ? 'selected' : '' }}>Siswa</option>
                    <option value="penjual" {{ old('role', $user->role) === 'penjual' ? 'selected' : '' }}>Penjual</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="mb-6">
                <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Stand <span class="text-neutral-400 normal-case">(untuk penjual)</span></label>
                <select name="stand_id" class="w-full px-5 py-3.5 rounded-2xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-red-400 transition-all">
                    <option value="">— Tidak ada —</option>
                    @foreach($stands as $stand)
                    <option value="{{ $stand->id }}" {{ old('stand_id', $user->stand_id) == $stand->id ? 'selected' : '' }}>{{ $stand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.users.index') }}" class="px-8 py-3.5 rounded-2xl border border-neutral-200 text-neutral-500 text-xs font-bold uppercase tracking-widest hover:bg-neutral-50 transition-all no-underline">Batal</a>
                <button type="submit" class="flex-1 bg-neutral-950 text-white py-3.5 rounded-2xl font-semibold text-xs uppercase tracking-widest hover:bg-red-500 transition-all flex items-center justify-center gap-2">
                    <iconify-icon icon="solar:check-circle-linear" style="font-size:18px;"></iconify-icon> Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
