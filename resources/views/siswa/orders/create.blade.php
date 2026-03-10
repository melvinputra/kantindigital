@extends('layouts.siswa')
@section('title', 'Buat Pesanan')

@section('content')
<div class="mb-8">
    <a href="{{ route('siswa.stands.show', $stand) }}" class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest hover:text-neutral-950 transition-all inline-flex items-center gap-1 mb-2">
        <iconify-icon icon="solar:arrow-left-linear" style="font-size: 14px;"></iconify-icon> Kembali
    </a>
    <h1 class="text-3xl font-semibold tracking-tighter text-neutral-950">Pre-Order dari <span class="text-neutral-400 italic">{{ $stand->name }}</span></h1>
</div>

<div class="bg-white border border-neutral-100 rounded-[2.5rem] shadow-sm overflow-hidden">
    <div class="p-8">
        <form action="{{ route('siswa.orders.store') }}" method="POST" id="orderForm">
            @csrf
            <input type="hidden" name="stand_id" value="{{ $stand->id }}">

            @if($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-6 py-4 rounded-2xl">
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <h3 class="text-sm font-semibold tracking-tight text-neutral-950 mb-4 flex items-center gap-2">
                <iconify-icon icon="solar:checklist-minimalistic-linear" style="font-size: 18px;" class="text-yellow-500"></iconify-icon>
                Pilih Menu
            </h3>

            <div class="overflow-x-auto mb-8">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-neutral-100">
                            <th class="px-4 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Menu</th>
                            <th class="px-4 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Harga</th>
                            <th class="px-4 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest" style="width:120px">Jumlah</th>
                            <th class="px-4 py-3 text-[10px] font-bold text-neutral-400 uppercase tracking-widest text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($menus as $index => $menu)
                        <tr class="border-b border-neutral-50 hover:bg-neutral-50/50 transition-colors">
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    @if($menu->photo)
                                        <img src="{{ asset('storage/' . $menu->photo) }}" class="w-10 h-10 rounded-xl object-cover" alt="{{ $menu->name }}">
                                    @else
                                        <div class="w-10 h-10 rounded-xl bg-neutral-100 flex items-center justify-center">
                                            <iconify-icon icon="solar:gallery-minimalistic-linear" class="text-neutral-300" style="font-size: 16px;"></iconify-icon>
                                        </div>
                                    @endif
                                    <span class="text-sm font-medium text-neutral-950">{{ $menu->name }}</span>
                                </div>
                                <input type="hidden" name="items[{{ $index }}][menu_id]" value="{{ $menu->id }}" disabled id="menu_id_{{ $index }}">
                            </td>
                            <td class="px-4 py-4 text-sm text-neutral-500">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                            <td class="px-4 py-4">
                                <input type="number" class="w-full bg-neutral-50 border border-neutral-200 rounded-xl px-3 py-2 text-sm text-center focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 transition-all qty-input"
                                    data-price="{{ $menu->price }}" data-index="{{ $index }}"
                                    min="0" value="0">
                            </td>
                            <td class="px-4 py-4 text-sm font-semibold text-neutral-950 text-right" id="subtotal_{{ $index }}">Rp 0</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-yellow-50/50">
                            <td colspan="3" class="px-4 py-4 text-sm font-bold text-neutral-950 text-right">Total:</td>
                            <td class="px-4 py-4 text-lg font-bold text-neutral-950 text-right tracking-tighter" id="totalPrice">Rp 0</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-2">Waktu Pengambilan</label>
                    <select name="pickup_session" class="w-full bg-neutral-50 border border-neutral-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 transition-all appearance-none" required>
                        <option value="">— Pilih —</option>
                        <option value="istirahat_1">Istirahat 1</option>
                        <option value="istirahat_2">Istirahat 2</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-2">Metode Pembayaran</label>
                    <select name="payment_method" class="w-full bg-neutral-50 border border-neutral-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 transition-all appearance-none" required>
                        <option value="">— Pilih —</option>
                        <option value="saldo">Canteen Pay (Saldo: Rp {{ number_format(auth()->user()->balance, 0, ',', '.') }})</option>
                        <option value="cash">Cash</option>
                    </select>
                </div>
            </div>

            <div class="mb-8">
                <label class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest block mb-2">Catatan <span class="text-neutral-300 normal-case">(opsional)</span></label>
                <textarea name="notes" rows="2" class="w-full bg-neutral-50 border border-neutral-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400 transition-all resize-none placeholder:text-neutral-400"
                    placeholder="Contoh: Tidak pedas, tanpa sambal...">{{ old('notes') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('siswa.stands.show', $stand) }}" class="bg-neutral-50 hover:bg-neutral-100 text-neutral-950 px-6 py-3 rounded-xl font-semibold text-[10px] uppercase tracking-widest border border-neutral-200 transition-all">
                    Batal
                </a>
                <button type="submit" id="submitBtn" disabled class="bg-neutral-950 text-white px-8 py-3 rounded-xl font-semibold text-[10px] uppercase tracking-widest hover:bg-yellow-400 hover:text-neutral-950 transition-all disabled:opacity-40 disabled:cursor-not-allowed inline-flex items-center gap-2">
                    <iconify-icon icon="solar:cart-check-linear" style="font-size: 18px;"></iconify-icon>
                    Buat Pesanan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('orderForm');
    const qtyInputs = document.querySelectorAll('.qty-input');
    const submitBtn = document.getElementById('submitBtn');

    function updateTotals() {
        let total = 0;
        let hasItems = false;

        qtyInputs.forEach(input => {
            const qty = parseInt(input.value) || 0;
            const price = parseFloat(input.dataset.price);
            const index = input.dataset.index;
            const subtotal = qty * price;

            document.getElementById('subtotal_' + index).textContent = 'Rp ' + subtotal.toLocaleString('id-ID');

            const menuInput = document.getElementById('menu_id_' + index);
            const qtyHidden = document.querySelector(`input[name="items[${index}][quantity]"]`);

            if (qty > 0) {
                hasItems = true;
                total += subtotal;
                menuInput.disabled = false;

                if (!qtyHidden) {
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = `items[${index}][quantity]`;
                    hidden.value = qty;
                    form.appendChild(hidden);
                } else {
                    qtyHidden.value = qty;
                }
            } else {
                menuInput.disabled = true;
                if (qtyHidden) qtyHidden.remove();
            }
        });

        document.getElementById('totalPrice').textContent = 'Rp ' + total.toLocaleString('id-ID');
        submitBtn.disabled = !hasItems;
    }

    qtyInputs.forEach(input => input.addEventListener('input', updateTotals));
});
</script>
@endpush
@endsection
