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

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $activeOrders = Order::where('user_id', $user->id)
            ->whereIn('order_status', ['menunggu', 'diproses', 'siap'])
            ->with(['stand', 'orderItems.menu'])
            ->latest()
            ->get();

        $stands = Stand::withCount(['menus' => function ($q) {
            $q->where('status', 'available');
        }])->get();

        $menus = Menu::where('status', 'available')
            ->with('stand')
            ->latest()
            ->take(6)
            ->get();

        return view('siswa.dashboard', compact('user', 'activeOrders', 'stands', 'menus'));
    }
}
