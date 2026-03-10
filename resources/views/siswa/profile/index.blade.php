@extends('layouts.siswa')
@section('title', 'Profil Saya')

@section('content')
<div class="mb-8">
    <span class="text-[10px] font-bold text-yellow-500 uppercase tracking-[0.2em] block mb-2">Profil</span>
    <h1 class="text-3xl font-semibold tracking-tighter text-neutral-950">Profil Saya</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    {{-- Update Profile --}}
    <div class="bg-white border border-neutral-100 rounded-[2.5rem] p-8 shadow-sm">
        <h3 class="text-sm font-semibold tracking-tight text-neutral-950 mb-6 flex items-center gap-2">
            <iconify-icon icon="solar:user-linear" style="font-size: 18px;" class="text-yellow-500"></iconify-icon>
            Informasi Akun
        </h3>
        <form action="{{ route('siswa.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                    class="w-full px-5 py-3.5 rounded-2xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/20 transition-all @error('name') !border-red-400 @enderror" required>
                @error('name') <p class="text-xs text-red-500 mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                    class="w-full px-5 py-3.5 rounded-2xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/20 transition-all @error('email') !border-red-400 @enderror" required>
                @error('email') <p class="text-xs text-red-500 mt-2">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="bg-neutral-950 text-white px-8 py-3 rounded-xl font-semibold text-[10px] uppercase tracking-widest hover:bg-yellow-400 hover:text-neutral-950 transition-all inline-flex items-center gap-2">
                <iconify-icon icon="solar:check-circle-linear" style="font-size: 18px;"></iconify-icon>
                Simpan Perubahan
            </button>
        </form>
    </div>

    {{-- Update Password --}}
    <div class="bg-white border border-neutral-100 rounded-[2.5rem] p-8 shadow-sm">
        <h3 class="text-sm font-semibold tracking-tight text-neutral-950 mb-6 flex items-center gap-2">
            <iconify-icon icon="solar:lock-linear" style="font-size: 18px;" class="text-yellow-500"></iconify-icon>
            Ubah Password
        </h3>
        <form action="{{ route('siswa.profile.password') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Password Lama</label>
                <input type="password" name="current_password"
                    class="w-full px-5 py-3.5 rounded-2xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/20 transition-all @error('current_password') !border-red-400 @enderror" required>
                @error('current_password') <p class="text-xs text-red-500 mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="mb-5">
                <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Password Baru</label>
                <input type="password" name="password"
                    class="w-full px-5 py-3.5 rounded-2xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/20 transition-all @error('password') !border-red-400 @enderror" required>
                @error('password') <p class="text-xs text-red-500 mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation"
                    class="w-full px-5 py-3.5 rounded-2xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/20 transition-all" required>
            </div>

            <button type="submit" class="bg-neutral-950 text-white px-8 py-3 rounded-xl font-semibold text-[10px] uppercase tracking-widest hover:bg-yellow-400 hover:text-neutral-950 transition-all inline-flex items-center gap-2">
                <iconify-icon icon="solar:lock-linear" style="font-size: 18px;"></iconify-icon>
                Ubah Password
            </button>
        </form>
    </div>
</div>
@endsection
