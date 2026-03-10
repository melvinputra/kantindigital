<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Stand;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function create(Stand $stand)
    {
        $menus = $stand->menus()->where('status', 'available')->where('stock', '>', 0)->get();
        return view('siswa.orders.create', compact('stand', 'menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'stand_id' => 'required|exists:stands,id',
            'pickup_session' => 'required|in:istirahat_1,istirahat_2',
            'payment_method' => 'required|in:saldo,cash',
            'notes' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $user = auth()->user();
        $items = $request->input('items');

        // Calculate total
        $totalPrice = 0;
        $orderItems = [];

        foreach ($items as $item) {
            $menu = Menu::findOrFail($item['menu_id']);

            if ($menu->stand_id != $request->stand_id) {
                return back()->with('error', 'Menu tidak sesuai dengan stand.');
            }

            if (!$menu->isAvailable()) {
                return back()->with('error', "Menu {$menu->name} sedang tidak tersedia.");
            }

            $subtotal = $menu->price * $item['quantity'];
            $totalPrice += $subtotal;

            $orderItems[] = [
                'menu_id' => $menu->id,
                'quantity' => $item['quantity'],
                'price' => $menu->price,
            ];
        }

        // Check balance if payment method is saldo
        if ($request->payment_method === 'saldo') {
            if ($user->balance < $totalPrice) {
                return back()->with('error', 'Saldo tidak mencukupi. Saldo Anda: Rp ' . number_format($user->balance, 0, ',', '.'));
            }
        }

        DB::beginTransaction();

        try {
            $order = Order::create([
                'order_code' => Order::generateOrderCode(),
                'user_id' => $user->id,
                'stand_id' => $request->stand_id,
                'pickup_session' => $request->pickup_session,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'saldo' ? 'paid' : 'pending',
                'order_status' => 'menunggu',
                'total_price' => $totalPrice,
                'notes' => $request->notes,
            ]);

            foreach ($orderItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['menu_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);

                // Decrement stock
                $menu = Menu::find($item['menu_id']);
                if ($menu) {
                    $menu->decrement('stock', $item['quantity']);
                    if ($menu->stock <= 0) {
                        $menu->update(['status' => 'out_of_stock']);
                    }
                }
            }

            // Deduct balance if payment method is saldo
            if ($request->payment_method === 'saldo') {
                $user->decrement('balance', $totalPrice);

                Transaction::create([
                    'user_id' => $user->id,
                    'type' => 'payment',
                    'amount' => $totalPrice,
                    'method' => 'saldo',
                    'status' => 'success',
                ]);
            }

            DB::commit();

            return redirect()->route('siswa.orders.show', $order)
                ->with('success', 'Pesanan berhasil dibuat! Kode: ' . $order->order_code);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat membuat pesanan.');
        }
    }

    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['stand', 'orderItems.menu'])
            ->latest()
            ->paginate(10);

        return view('siswa.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['stand', 'orderItems.menu']);
        return view('siswa.orders.show', compact('order'));
    }

    /**
     * Cancel an order (only when status is 'menunggu').
     * If payment was via saldo, refund the balance.
     */
    public function cancel(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->order_status !== 'menunggu') {
            return back()->with('error', 'Hanya pesanan dengan status "Menunggu" yang dapat dibatalkan.');
        }

        DB::beginTransaction();

        try {
            $order->update(['order_status' => 'dibatalkan']);

            // Refund saldo if paid via saldo
            if ($order->payment_method === 'saldo' && $order->payment_status === 'paid') {
                $user = auth()->user();
                $user->increment('balance', $order->total_price);

                Transaction::create([
                    'user_id' => $user->id,
                    'type' => 'refund',
                    'amount' => $order->total_price,
                    'method' => 'saldo',
                    'status' => 'success',
                ]);

                $order->update(['payment_status' => 'refunded']);
            }

            DB::commit();

            return back()->with('success', 'Pesanan berhasil dibatalkan.' . ($order->payment_method === 'saldo' ? ' Saldo Anda telah dikembalikan.' : ''));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat membatalkan pesanan.');
        }
    }
}
