@extends('layouts.siswa')
@section('title', 'Keranjang')

@section('content')
<div class="mb-8">
    <span class="text-[10px] font-bold text-yellow-500 uppercase tracking-[0.2em] block mb-2">Keranjang Belanja</span>
    <h1 class="text-3xl font-semibold tracking-tighter text-neutral-950">Keranjang Kamu</h1>
</div>

@if(count($cartItems) > 0)
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    {{-- Cart Items --}}
    <div class="lg:col-span-8">
        <div class="bg-white border border-neutral-100 rounded-[2.5rem] overflow-hidden shadow-sm">
            <div class="px-8 py-5 border-b border-neutral-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold tracking-tight text-neutral-950 flex items-center gap-2">
                    <iconify-icon icon="solar:cart-large-minimalistic-linear" style="font-size: 18px;" class="text-yellow-500"></iconify-icon>
                    {{ $stand->name ?? 'Stand' }}
                </h3>
                <button onclick="clearCart()" class="text-[10px] font-bold text-red-400 uppercase tracking-widest hover:text-red-600 transition-all">
                    Kosongkan
                </button>
            </div>

            <div class="divide-y divide-neutral-50">
                @foreach($cartItems as $item)
                <div class="px-8 py-5 flex items-center gap-6 cart-item" data-menu-id="{{ $item['menu']->id }}">
                    {{-- Image --}}
                    <div class="w-16 h-16 rounded-2xl overflow-hidden flex-shrink-0">
                        @if($item['menu']->photo)
                            <img src="{{ asset('storage/' . $item['menu']->photo) }}" class="w-full h-full object-cover" alt="{{ $item['menu']->name }}">
                        @else
                            <div class="w-full h-full bg-neutral-100 flex items-center justify-center">
                                <iconify-icon icon="solar:gallery-minimalistic-linear" class="text-neutral-300" style="font-size: 20px;"></iconify-icon>
                            </div>
                        @endif
                    </div>

                    {{-- Info --}}
                    <div class="flex-1 min-w-0">
                        <h4 class="font-semibold text-sm tracking-tight text-neutral-950">{{ $item['menu']->name }}</h4>
                        <span class="text-xs text-neutral-400">Rp {{ number_format($item['menu']->price, 0, ',', '.') }} / item</span>
                    </div>

                    {{-- Quantity Controls --}}
                    <div class="flex items-center gap-2">
                        <button onclick="updateQty({{ $item['menu']->id }}, {{ $item['quantity'] - 1 }})" class="w-8 h-8 rounded-lg bg-neutral-100 flex items-center justify-center hover:bg-neutral-200 transition-all text-neutral-600">
                            <iconify-icon icon="solar:minus-circle-linear" style="font-size: 16px;"></iconify-icon>
                        </button>
                        <span class="w-8 text-center text-sm font-bold text-neutral-950 qty-display">{{ $item['quantity'] }}</span>
                        <button onclick="updateQty({{ $item['menu']->id }}, {{ $item['quantity'] + 1 }})" class="w-8 h-8 rounded-lg bg-neutral-100 flex items-center justify-center hover:bg-neutral-200 transition-all text-neutral-600">
                            <iconify-icon icon="solar:add-circle-linear" style="font-size: 16px;"></iconify-icon>
                        </button>
                    </div>

                    {{-- Subtotal --}}
                    <div class="text-right min-w-[80px]">
                        <span class="text-sm font-bold text-neutral-950 tracking-tighter item-subtotal">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                    </div>

                    {{-- Remove --}}
                    <button onclick="removeItem({{ $item['menu']->id }})" class="text-neutral-300 hover:text-red-500 transition-all">
                        <iconify-icon icon="solar:trash-bin-minimalistic-linear" style="font-size: 18px;"></iconify-icon>
                    </button>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Checkout Sidebar --}}
    <div class="lg:col-span-4">
        <div class="bg-white border border-neutral-100 rounded-[2.5rem] p-8 shadow-sm sticky top-28">
            <h3 class="text-sm font-semibold tracking-tight text-neutral-950 mb-6 flex items-center justify-between">
                Ringkasan Pesanan
                <iconify-icon icon="solar:bill-check-linear" class="text-neutral-300" style="font-size: 20px;"></iconify-icon>
            </h3>

            <div class="space-y-3 mb-6">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-neutral-500">Stand</span>
                    <span class="text-sm font-semibold text-neutral-950">{{ $stand->name ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-neutral-500">Total Item</span>
                    <span class="text-sm font-semibold text-neutral-950" id="totalItemCount">{{ array_sum(array_column($cartItems, 'quantity')) }}</span>
                </div>
                <hr class="border-neutral-100">
                <div class="flex justify-between items-center">
                    <span class="text-sm font-bold text-neutral-950">Total</span>
                    <span class="text-lg font-bold text-neutral-950 tracking-tighter" id="cartTotalPrice">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                </div>
            </div>

            <form action="{{ route('siswa.cart.checkout') }}" method="POST">
                @csrf
                <div class="space-y-4 mb-6">
                    <div>
                        <label class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-2">Waktu Pengambilan</label>
                        <select name="pickup_session" required class="w-full bg-neutral-50 border border-neutral-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 transition-all appearance-none">
                            <option value="">— Pilih —</option>
                            <option value="istirahat_1">Istirahat 1</option>
                            <option value="istirahat_2">Istirahat 2</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-2">Pembayaran</label>
                        <select name="payment_method" required class="w-full bg-neutral-50 border border-neutral-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 transition-all appearance-none">
                            <option value="">— Pilih —</option>
                            <option value="saldo">Canteen Pay (Rp {{ number_format(auth()->user()->balance, 0, ',', '.') }})</option>
                            <option value="cash">Cash</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-2">Catatan <span class="text-neutral-300 normal-case">(opsional)</span></label>
                        <textarea name="notes" rows="2" class="w-full bg-neutral-50 border border-neutral-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 transition-all resize-none placeholder:text-neutral-400"
                            placeholder="Contoh: Tidak pedas, tanpa sambal...">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <button type="submit" class="w-full bg-neutral-950 text-white py-4 rounded-2xl font-semibold text-[10px] uppercase tracking-widest hover:bg-yellow-400 hover:text-neutral-950 transition-all flex items-center justify-center gap-2">
                    <iconify-icon icon="solar:cart-check-linear" style="font-size: 18px;"></iconify-icon>
                    Checkout Pesanan
                </button>
            </form>
        </div>
    </div>
</div>
@else
<div class="bg-white border border-neutral-100 rounded-[2.5rem] p-16 text-center shadow-sm">
    <iconify-icon icon="solar:cart-large-minimalistic-linear" class="text-neutral-200 mb-4" style="font-size: 64px;"></iconify-icon>
    <h3 class="text-lg font-semibold tracking-tight text-neutral-950 mb-2">Keranjang Kosong</h3>
    <p class="text-sm text-neutral-400 mb-6">Yuk pilih menu dari stand favoritmu!</p>
    <a href="{{ route('siswa.stands.index') }}" class="bg-neutral-950 text-white px-8 py-3 rounded-xl font-semibold text-[10px] uppercase tracking-widest hover:bg-yellow-400 hover:text-neutral-950 transition-all inline-flex items-center gap-2">
        <iconify-icon icon="solar:shop-2-linear" style="font-size: 18px;"></iconify-icon>
        Lihat Stand
    </a>
</div>
@endif

@push('scripts')
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

function updateQty(menuId, newQty) {
    if (newQty < 0) return;

    if (newQty === 0) {
        removeItem(menuId);
        return;
    }

    fetch('{{ route("siswa.cart.update") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
        },
        body: JSON.stringify({ menu_id: menuId, quantity: newQty })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function removeItem(menuId) {
    fetch('{{ route("siswa.cart.remove") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
        },
        body: JSON.stringify({ menu_id: menuId })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function clearCart() {
    showConfirm('Kosongkan keranjang? Semua item akan dihapus.', () => {
        fetch('{{ route("siswa.cart.clear") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    });
}
</script>
@endpush
@endsection
