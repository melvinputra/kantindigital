@extends('layouts.penjual')
@section('title', 'Edit Menu')
@section('page-title', 'Edit Menu: ' . $menu->name)

@section('content')
<div class="max-w-2xl">
    <div class="bg-white border border-neutral-200/60 rounded-[2.5rem] p-8 md:p-10">
        <form action="{{ route('penjual.menus.update', $menu) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            {{-- Nama Menu --}}
            <div class="mb-6">
                <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Nama Menu</label>
                <input type="text" name="name" value="{{ old('name', $menu->name) }}"
                    class="w-full px-5 py-3.5 rounded-2xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/20 transition-all placeholder:text-neutral-400 @error('name') !border-red-400 @enderror"
                    required>
                @error('name') <p class="text-xs text-red-500 mt-2 mb-0">{{ $message }}</p> @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="mb-6">
                <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Deskripsi <span class="text-neutral-400 normal-case">(opsional)</span></label>
                <textarea name="description" rows="3"
                    class="w-full px-5 py-3.5 rounded-2xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/20 transition-all placeholder:text-neutral-400 resize-none @error('description') !border-red-400 @enderror"
                    placeholder="Deskripsi singkat tentang menu ini...">{{ old('description', $menu->description) }}</textarea>
                @error('description') <p class="text-xs text-red-500 mt-2 mb-0">{{ $message }}</p> @enderror
            </div>

            {{-- Kategori --}}
            <div class="mb-6">
                <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Kategori</label>
                <div class="flex gap-3">
                    @foreach(['makanan' => '🍱 Makanan', 'minuman' => '🥤 Minuman', 'snack' => '🍿 Snack'] as $val => $label)
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" name="category" value="{{ $val }}" {{ old('category', $menu->category) === $val ? 'checked' : '' }} class="peer hidden">
                        <div class="py-3.5 px-4 rounded-2xl border border-neutral-200 text-center text-xs font-bold uppercase tracking-widest text-neutral-400 peer-checked:bg-neutral-950 peer-checked:text-white peer-checked:border-neutral-950 transition-all">
                            {{ $label }}
                        </div>
                    </label>
                    @endforeach
                </div>
                @error('category') <p class="text-xs text-red-500 mt-2 mb-0">{{ $message }}</p> @enderror
            </div>

            {{-- Harga --}}
            <div class="mb-6">
                <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Harga</label>
                <div class="relative">
                    <span class="absolute left-5 top-1/2 -translate-y-1/2 text-xs font-semibold text-neutral-400">Rp</span>
                    <input type="number" name="price" value="{{ old('price', $menu->price) }}" min="0"
                        class="w-full pl-12 pr-5 py-3.5 rounded-2xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/20 transition-all placeholder:text-neutral-400 @error('price') !border-red-400 @enderror"
                        required>
                </div>
                @error('price') <p class="text-xs text-red-500 mt-2 mb-0">{{ $message }}</p> @enderror
            </div>

            {{-- Stok --}}
            <div class="mb-6">
                <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Stok</label>
                <input type="number" name="stock" value="{{ old('stock', $menu->stock) }}" min="0"
                    class="w-full px-5 py-3.5 rounded-2xl border border-neutral-200 bg-neutral-50 text-sm font-medium text-neutral-950 focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/20 transition-all placeholder:text-neutral-400 @error('stock') !border-red-400 @enderror"
                    placeholder="Jumlah stok" required>
                @error('stock') <p class="text-xs text-red-500 mt-2 mb-0">{{ $message }}</p> @enderror
            </div>

            {{-- Foto --}}
            <div class="mb-6">
                <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Foto Menu</label>
                @if($menu->photo)
                    <div class="mb-3 inline-block">
                        <img src="{{ asset('storage/' . $menu->photo) }}" class="rounded-2xl border border-neutral-100" style="width:120px; height:120px; object-fit:cover;" alt="{{ $menu->name }}">
                    </div>
                @endif
                <div class="border-2 border-dashed border-neutral-200 rounded-2xl p-6 text-center hover:border-yellow-400 transition-colors cursor-pointer relative">
                    <input type="file" name="photo" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" id="photoInput">
                    <div id="photoPreviewArea">
                        <iconify-icon icon="solar:camera-add-linear" class="text-neutral-300 mb-1" style="font-size:32px;"></iconify-icon>
                        <p class="text-xs text-neutral-400 mb-0">{{ $menu->photo ? 'Ganti foto (opsional)' : 'Upload foto menu' }}</p>
                    </div>
                </div>
                @error('photo') <p class="text-xs text-red-500 mt-2 mb-0">{{ $message }}</p> @enderror
            </div>

            {{-- Status --}}
            <div class="mb-8">
                <label class="block text-xs font-bold text-neutral-950 uppercase tracking-widest mb-2">Status</label>
                <div class="flex gap-3">
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" name="status" value="available" {{ old('status', $menu->status) === 'available' ? 'checked' : '' }} class="peer hidden">
                        <div class="py-3.5 px-5 rounded-2xl border border-neutral-200 text-center text-xs font-bold uppercase tracking-widest text-neutral-400 peer-checked:bg-yellow-400 peer-checked:text-neutral-950 peer-checked:border-yellow-400 transition-all">
                            Tersedia
                        </div>
                    </label>
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" name="status" value="out_of_stock" {{ old('status', $menu->status) === 'out_of_stock' ? 'checked' : '' }} class="peer hidden">
                        <div class="py-3.5 px-5 rounded-2xl border border-neutral-200 text-center text-xs font-bold uppercase tracking-widest text-neutral-400 peer-checked:bg-red-100 peer-checked:text-red-600 peer-checked:border-red-200 transition-all">
                            Habis
                        </div>
                    </label>
                </div>
                @error('status') <p class="text-xs text-red-500 mt-2 mb-0">{{ $message }}</p> @enderror
            </div>

            {{-- Buttons --}}
            <div class="flex gap-3">
                <a href="{{ route('penjual.menus.index') }}" class="px-8 py-3.5 rounded-2xl border border-neutral-200 text-neutral-500 text-xs font-bold uppercase tracking-widest hover:bg-neutral-50 transition-all no-underline text-center">
                    Batal
                </a>
                <button type="submit" class="flex-1 bg-neutral-950 text-white py-3.5 rounded-2xl font-semibold text-xs uppercase tracking-widest hover:bg-yellow-400 hover:text-neutral-950 transition-all shadow-xl shadow-neutral-950/20 flex items-center justify-center gap-2">
                    <iconify-icon icon="solar:check-circle-linear" style="font-size:18px;"></iconify-icon> Update Menu
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('photoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(ev) {
            document.getElementById('photoPreviewArea').innerHTML = '<img src="'+ev.target.result+'" class="mx-auto rounded-xl" style="max-height:160px; object-fit:cover;">';
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endpush
@endsection
