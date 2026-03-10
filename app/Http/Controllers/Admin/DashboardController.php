<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Stand;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalSiswa = User::where('role', 'siswa')->count();
        $totalPenjual = User::where('role', 'penjual')->count();
        $totalStands = Stand::count();
        $todayOrders = Order::whereDate('created_at', today())->count();
        $todayRevenue = Order::whereDate('created_at', today())
            ->where('payment_status', 'paid')
            ->sum('total_price');

        $recentOrders = Order::with(['user', 'stand'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalSiswa', 'totalPenjual', 'totalStands',
            'todayOrders', 'todayRevenue', 'recentOrders'
        ));
    }
}
