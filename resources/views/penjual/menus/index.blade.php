@extends('layouts.penjual')
@section('title', 'Kelola Menu')
@section('page-title', 'Kelola Menu')

@section('header-actions')
<a href="{{ route('penjual.menus.create') }}" class="bg-neutral-950 text-white no-underline px-6 py-3.5 rounded-2xl font-semibold text-xs hover:scale-105 transition-all shadow-xl shadow-neutral-950/20 flex items-center gap-2">
    <iconify-icon icon="solar:add-circle-linear" style="font-size:18px;"></iconify-icon> Tambah Menu
</a>
@endsection

@section('content')
{{-- Menu Grid --}}
@if($menus->count())
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($menus as $menu)
    <div class="bg-white border border-neutral-200/60 rounded-[2.5rem] p-4 group hover:shadow-2xl hover:shadow-neutral-200/50 transition-all duration-700">
        {{-- Photo --}}
        <div class="aspect-[4/3] rounded-[2rem] overflow-hidden bg-neutral-100 relative mb-5">
            @if($menu->photo)
                <img src="{{ asset('storage/' . $menu->photo) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000" alt="{{ $menu->name }}">
            @else
                <div class="w-full h-full flex items-center justify-center">
                    <iconify-icon icon="solar:plate-linear" class="text-neutral-300" style="font-size:64px;"></iconify-icon>
                </div>
            @endif
            {{-- Status Badge --}}
            <div class="absolute top-4 right-4">
                @if($menu->status === 'available')
                    <span class="px-3 py-1.5 rounded-full text-green-700 font-bold uppercase" style="font-size:9px; letter-spacing:0.1em; background:rgba(255,255,255,0.9); backdrop-filter:blur(8px);">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-green-500 mr-1 align-middle"></span> Tersedia
                    </span>
                @else
                    <span class="px-3 py-1.5 rounded-full text-red-600 font-bold uppercase" style="font-size:9px; letter-spacing:0.1em; background:rgba(255,255,255,0.9); backdrop-filter:blur(8px);">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-red-500 mr-1 align-middle"></span> Habis
                    </span>
                @endif
            </div>
        </div>

        {{-- Info --}}
        <div class="px-3 pb-3">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <h3 class="text-lg font-semibold tracking-tight text-neutral-950 mb-1">{{ $menu->name }}</h3>
                    @php
                        $catStyles = ['makanan' => 'bg-orange-50 text-orange-600', 'minuman' => 'bg-blue-50 text-blue-600', 'snack' => 'bg-purple-50 text-purple-600'];
                        $catIcons = ['makanan' => '🍱', 'minuman' => '🥤', 'snack' => '🍿'];
                    @endphp
                    <span class="inline-block px-2.5 py-0.5 rounded-lg {{ $catStyles[$menu->category] ?? 'bg-neutral-50 text-neutral-500' }} font-bold uppercase" style="font-size:9px; letter-spacing:0.1em;">
                        {{ $catIcons[$menu->category] ?? '' }} {{ ucfirst($menu->category ?? 'makanan') }}
                    </span>
                </div>
                <span class="text-lg font-semibold text-neutral-950">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
            </div>
            @if($menu->description)
                <p class="text-xs text-neutral-400 mb-4 line-clamp-2">{{ $menu->description }}</p>
            @else
                <div class="mb-4"></div>
            @endif

            {{-- Actions --}}
            <div class="flex gap-2">
                <a href="{{ route('penjual.menus.edit', $menu) }}" class="flex-1 py-3 rounded-xl bg-neutral-50 text-neutral-950 font-bold uppercase text-center hover:bg-neutral-950 hover:text-white transition-all duration-300 border border-neutral-100 no-underline flex items-center justify-center gap-1.5" style="font-size:10px; letter-spacing:0.1em;">
                    <iconify-icon icon="solar:pen-linear" style="font-size:14px;"></iconify-icon> Edit
                </a>
                <form action="{{ route('penjual.menus.destroy', $menu) }}" method="POST" onsubmit="event.preventDefault(); showConfirm('Yakin hapus menu ini? Tindakan ini tidak dapat dibatalkan.', () => this.submit(), { okLabel: 'Ya, Hapus', okClass: 'bg-red-500 text-white hover:bg-red-600' })" class="m-0">
                    @csrf @method('DELETE')
                    <button type="submit" class="py-3 px-4 rounded-xl bg-neutral-50 text-red-400 font-bold uppercase hover:bg-red-500 hover:text-white transition-all duration-300 border border-neutral-100" style="font-size:10px; letter-spacing:0.1em;">
                        <iconify-icon icon="solar:trash-bin-minimalistic-linear" style="font-size:14px;"></iconify-icon>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-8">{{ $menus->links() }}</div>
@else
<div class="bg-neutral-50 border border-dashed border-neutral-200 rounded-[2rem] p-16 text-center">
    <div class="w-20 h-20 rounded-full bg-white mx-auto flex items-center justify-center mb-5 shadow-sm border border-neutral-100">
        <iconify-icon icon="solar:plate-linear" class="text-neutral-300" style="font-size:40px;"></iconify-icon>
    </div>
    <h4 class="text-lg font-semibold tracking-tight text-neutral-950 mb-2">Belum Ada Menu</h4>
    <p class="text-xs text-neutral-400 mb-6">Klik tombol di bawah untuk menambahkan menu pertamamu.</p>
    <a href="{{ route('penjual.menus.create') }}" class="bg-neutral-950 text-white no-underline px-8 py-4 rounded-2xl font-semibold text-xs hover:scale-105 transition-all shadow-xl shadow-neutral-950/20 inline-flex items-center gap-2">
        <iconify-icon icon="solar:add-circle-linear" style="font-size:18px;"></iconify-icon> Tambah Menu
    </a>
</div>
@endif
@endsection
