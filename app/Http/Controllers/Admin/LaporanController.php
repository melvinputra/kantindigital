<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Stand;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', today()->format('Y-m-d'));
        $endDate = $request->input('end_date', today()->format('Y-m-d'));
        $standId = $request->input('stand_id');

        $query = Order::whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->where('payment_status', 'paid')
            ->with(['user', 'stand', 'orderItems.menu'])
            ->latest();

        if ($standId) {
            $query->where('stand_id', $standId);
        }

        $orders = $query->get();

        $totalOrders = $orders->count();
        $totalRevenue = $orders->sum('total_price');
        $bySaldo = $orders->where('payment_method', 'saldo')->sum('total_price');
        $byCash = $orders->where('payment_method', 'cash')->sum('total_price');

        $stands = Stand::all();

        // Revenue per stand
        $revenueByStand = $orders->groupBy('stand_id')->map(function ($group) {
            return [
                'stand_name' => $group->first()->stand->name ?? 'Unknown',
                'total_orders' => $group->count(),
                'total_revenue' => $group->sum('total_price'),
            ];
        });

        return view('admin.laporan.index', compact(
            'orders', 'totalOrders', 'totalRevenue', 'bySaldo', 'byCash',
            'startDate', 'endDate', 'stands', 'standId', 'revenueByStand'
        ));
    }
}
