<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Stand;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Show the cart page.
     */
    public function index()
    {
        $cart = session('cart', []);
        $standId = session('cart_stand_id');
        $stand = $standId ? Stand::find($standId) : null;

        $cartItems = [];
        $totalPrice = 0;

        foreach ($cart as $menuId => $qty) {
            $menu = Menu::with('stand')->find($menuId);
            if ($menu) {
                $subtotal = $menu->price * $qty;
                $totalPrice += $subtotal;
                $cartItems[] = [
                    'menu' => $menu,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ];
            }
        }

        return view('siswa.cart.index', compact('cartItems', 'totalPrice', 'stand'));
    }

    /**
     * Add a menu item to the cart (AJAX).
     */
    public function add(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'quantity' => 'sometimes|integer|min:1',
        ]);

        $menu = Menu::findOrFail($request->menu_id);

        if (!$menu->isAvailable()) {
            return response()->json(['success' => false, 'message' => 'Menu tidak tersedia.'], 422);
        }

        $cart = session('cart', []);
        $cartStandId = session('cart_stand_id');

        // If cart has items from a different stand, clear it first
        if ($cartStandId && $cartStandId != $menu->stand_id) {
            $cart = [];
            session()->forget('cart_stand_id');
        }

        $qty = $request->input('quantity', 1);
        $menuId = $menu->id;

        if (isset($cart[$menuId])) {
            $cart[$menuId] += $qty;
        } else {
            $cart[$menuId] = $qty;
        }

        session(['cart' => $cart, 'cart_stand_id' => $menu->stand_id]);

        $totalItems = array_sum($cart);

        return response()->json([
            'success' => true,
            'message' => "{$menu->name} ditambahkan ke keranjang!",
            'cart_count' => $totalItems,
        ]);
    }

    /**
     * Update item quantity in cart (AJAX).
     */
    public function update(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'quantity' => 'required|integer|min:0',
        ]);

        $cart = session('cart', []);
        $menuId = $request->menu_id;

        if ($request->quantity <= 0) {
            unset($cart[$menuId]);
        } else {
            $cart[$menuId] = $request->quantity;
        }

        if (empty($cart)) {
            session()->forget(['cart', 'cart_stand_id']);
        } else {
            session(['cart' => $cart]);
        }

        // Recalculate total
        $totalPrice = 0;
        foreach ($cart as $id => $qty) {
            $menu = Menu::find($id);
            if ($menu) {
                $totalPrice += $menu->price * $qty;
            }
        }

        $totalItems = array_sum($cart);

        return response()->json([
            'success' => true,
            'cart_count' => $totalItems,
            'total_price' => $totalPrice,
            'total_price_formatted' => 'Rp ' . number_format($totalPrice, 0, ',', '.'),
        ]);
    }

    /**
     * Remove an item from the cart (AJAX).
     */
    public function remove(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
        ]);

        $cart = session('cart', []);
        unset($cart[$request->menu_id]);

        if (empty($cart)) {
            session()->forget(['cart', 'cart_stand_id']);
        } else {
            session(['cart' => $cart]);
        }

        $totalItems = array_sum($cart);

        return response()->json([
            'success' => true,
            'message' => 'Item dihapus dari keranjang.',
            'cart_count' => $totalItems,
        ]);
    }

    /**
     * Clear the entire cart.
     */
    public function clear()
    {
        session()->forget(['cart', 'cart_stand_id']);

        return response()->json([
            'success' => true,
            'message' => 'Keranjang dikosongkan.',
            'cart_count' => 0,
        ]);
    }

    /**
     * Get cart count (for AJAX polling).
     */
    public function count()
    {
        $cart = session('cart', []);
        return response()->json([
            'cart_count' => array_sum($cart),
        ]);
    }

    /**
     * Checkout - process the cart into an order.
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'pickup_session' => 'required|in:istirahat_1,istirahat_2',
            'payment_method' => 'required|in:saldo,cash',
            'notes' => 'nullable|string|max:500',
        ]);

        $cart = session('cart', []);
        $standId = session('cart_stand_id');

        if (empty($cart) || !$standId) {
            return back()->with('error', 'Keranjang kosong.');
        }

        $user = auth()->user();
        $totalPrice = 0;
        $orderItems = [];

        foreach ($cart as $menuId => $qty) {
            $menu = Menu::findOrFail($menuId);

            if ($menu->stand_id != $standId) {
                return back()->with('error', 'Menu tidak sesuai dengan stand.');
            }

            if (!$menu->isAvailable()) {
                return back()->with('error', "Menu {$menu->name} sedang tidak tersedia.");
            }

            if ($menu->stock < $qty) {
                return back()->with('error', "Stok {$menu->name} tidak mencukupi (sisa: {$menu->stock}).");
            }

            $subtotal = $menu->price * $qty;
            $totalPrice += $subtotal;

            $orderItems[] = [
                'menu_id' => $menu->id,
                'quantity' => $qty,
                'price' => $menu->price,
            ];
        }

        if ($request->payment_method === 'saldo') {
            if ($user->balance < $totalPrice) {
                return back()->with('error', 'Saldo tidak mencukupi. Saldo Anda: Rp ' . number_format($user->balance, 0, ',', '.'));
            }
        }

        \DB::beginTransaction();

        try {
            $order = \App\Models\Order::create([
                'order_code' => \App\Models\Order::generateOrderCode(),
                'user_id' => $user->id,
                'stand_id' => $standId,
                'pickup_session' => $request->pickup_session,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'saldo' ? 'paid' : 'pending',
                'order_status' => 'menunggu',
                'total_price' => $totalPrice,
                'notes' => $request->notes,
            ]);

            foreach ($orderItems as $item) {
                \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['menu_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);

                // Decrement stock
                $menu = Menu::find($item['menu_id']);
                $menu->decrement('stock', $item['quantity']);
                if ($menu->stock <= 0) {
                    $menu->update(['status' => 'out_of_stock']);
                }
            }

            if ($request->payment_method === 'saldo') {
                $user->decrement('balance', $totalPrice);

                \App\Models\Transaction::create([
                    'user_id' => $user->id,
                    'type' => 'payment',
                    'amount' => $totalPrice,
                    'method' => 'saldo',
                    'status' => 'success',
                ]);
            }

            // Clear cart after successful order
            session()->forget(['cart', 'cart_stand_id']);

            \DB::commit();

            return redirect()->route('siswa.orders.show', $order)
                ->with('success', 'Pesanan berhasil dibuat! Kode: ' . $order->order_code);

        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat membuat pesanan.');
        }
    }
}
