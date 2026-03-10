@extends('layouts.siswa')
@section('title', 'Daftar Stand')

@section('content')
<div class="mb-8">
    <span class="text-[10px] font-bold text-yellow-500 uppercase tracking-[0.2em] block mb-2">Kantin TEFA</span>
    <h1 class="text-3xl font-semibold tracking-tighter text-neutral-950">Pilih Stand</h1>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($stands as $stand)
    <a href="{{ route('siswa.stands.show', $stand) }}" class="group bg-white border border-neutral-100 rounded-[2.5rem] p-8 hover:shadow-2xl hover:shadow-neutral-200/50 transition-all duration-500 block">
        <div class="flex items-center gap-4 mb-6">
            @php
                $standInitials = collect(explode(' ', $stand->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
            @endphp
            <div class="w-14 h-14 rounded-2xl bg-neutral-950 text-yellow-400 flex items-center justify-center font-bold text-lg group-hover:bg-yellow-400 group-hover:text-neutral-950 transition-colors duration-300">
                {{ $standInitials }}
            </div>
            <div>
                <h3 class="font-semibold tracking-tight text-neutral-950">{{ $stand->name }}</h3>
                <span class="text-[10px] text-green-500 font-medium">Buka • {{ $stand->menus_count }} Menu</span>
            </div>
        </div>
        <div class="flex items-center justify-between">
            <span class="px-4 py-1.5 rounded-full bg-neutral-50 border border-neutral-200 text-[10px] font-bold text-neutral-500 uppercase tracking-widest">Lihat Menu</span>
            <iconify-icon icon="solar:arrow-right-linear" class="text-neutral-300 group-hover:text-neutral-950 group-hover:translate-x-1 transition-all" style="font-size: 20px;"></iconify-icon>
        </div>
    </a>
    @endforeach
</div>
@endsection
