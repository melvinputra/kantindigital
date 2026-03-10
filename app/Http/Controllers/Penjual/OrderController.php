<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Transaction;
use App\Notifications\OrderStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $standId = auth()->user()->stand_id;

        $query = Order::where('stand_id', $standId)
            ->with(['user', 'orderItems.menu'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        $orders = $query->paginate(10);

        return view('penjual.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorizeOrder($order);
        $order->load(['user', 'orderItems.menu']);

        return view('penjual.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->authorizeOrder($order);

        $request->validate([
            'order_status' => 'required|in:diproses,siap,selesai',
        ]);

        $validTransitions = [
            'menunggu' => 'diproses',
            'diproses' => 'siap',
            'siap' => 'selesai',
        ];

        $currentStatus = $order->order_status;
        $newStatus = $request->order_status;

        if (!isset($validTransitions[$currentStatus]) || $validTransitions[$currentStatus] !== $newStatus) {
            return back()->with('error', 'Transisi status tidak valid.');
        }

        $order->update(['order_status' => $newStatus]);

        $order->user->notify(new OrderStatusNotification($order, $newStatus));

        return back()->with('success', 'Status pesanan berhasil diperbarui ke: ' . $newStatus);
    }

    public function confirmPayment(Order $order)
    {
        $this->authorizeOrder($order);

        if ($order->payment_method !== 'cash' || $order->payment_status === 'paid') {
            return back()->with('error', 'Pembayaran tidak dapat dikonfirmasi.');
        }

        $order->update(['payment_status' => 'paid']);

        return back()->with('success', 'Pembayaran cash berhasil dikonfirmasi.');
    }

    /**
     * Reject/cancel an order (only when status is 'menunggu').
     * If payment was via saldo, refund the balance.
     */
    public function reject(Order $order)
    {
        $this->authorizeOrder($order);

        if ($order->order_status !== 'menunggu') {
            return back()->with('error', 'Hanya pesanan dengan status "Menunggu" yang dapat ditolak.');
        }

        DB::beginTransaction();

        try {
            $order->update(['order_status' => 'dibatalkan']);

            $order->user->notify(new OrderStatusNotification($order, 'dibatalkan'));

            // Restore stock for each order item
            foreach ($order->orderItems as $item) {
                $menu = Menu::find($item->menu_id);
                if ($menu) {
                    $menu->increment('stock', $item->quantity);
                    if ($menu->stock > 0 && $menu->status === 'out_of_stock') {
                        $menu->update(['status' => 'available']);
                    }
                }
            }

            // Refund saldo if paid via saldo
            if ($order->payment_method === 'saldo' && $order->payment_status === 'paid') {
                $order->user->increment('balance', $order->total_price);

                Transaction::create([
                    'user_id' => $order->user_id,
                    'type' => 'refund',
                    'amount' => $order->total_price,
                    'method' => 'saldo',
                    'status' => 'success',
                ]);

                $order->update(['payment_status' => 'refunded']);
            }

            DB::commit();

            return back()->with('success', 'Pesanan berhasil ditolak.' . ($order->payment_method === 'saldo' ? ' Saldo siswa telah dikembalikan.' : ''));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat menolak pesanan.');
        }
    }

    private function authorizeOrder(Order $order): void
    {
        if ($order->stand_id !== auth()->user()->stand_id) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }
    }
}
