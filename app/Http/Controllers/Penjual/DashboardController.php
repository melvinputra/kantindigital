<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $standId = $user->stand_id;

        $todayOrders = Order::where('stand_id', $standId)
            ->whereDate('created_at', today())
            ->count();

        $todayRevenue = Order::where('stand_id', $standId)
            ->where('order_status', 'selesai')
            ->whereDate('created_at', today())
            ->sum('total_price');

        $completedOrders = Order::where('stand_id', $standId)
            ->where('order_status', 'selesai')
            ->whereDate('created_at', today())
            ->count();

        $pendingOrders = Order::where('stand_id', $standId)
            ->where('order_status', 'menunggu')
            ->with(['user', 'orderItems.menu'])
            ->latest()
            ->get();

        return view('penjual.dashboard', compact('user', 'todayOrders', 'todayRevenue', 'completedOrders', 'pendingOrders'));
    }
}
