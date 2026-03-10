<?php

namespace App\Http\Controllers\Penjual;

use App\Exports\LaporanExport;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    private function getDateRange(Request $request): array
    {
        $startDate = $request->input('start_date', today()->format('Y-m-d'));
        $endDate = $request->input('end_date', today()->format('Y-m-d'));

        return [$startDate, $endDate];
    }

    private function getOrders(int $standId, string $startDate, string $endDate)
    {
        return Order::where('stand_id', $standId)
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->where('order_status', 'selesai')
            ->with(['user', 'orderItems.menu'])
            ->latest()
            ->get();
    }

    public function index(Request $request)
    {
        $standId = auth()->user()->stand_id;
        [$startDate, $endDate] = $this->getDateRange($request);

        $orders = $this->getOrders($standId, $startDate, $endDate);

        $totalOrders = $orders->count();
        $totalRevenue = $orders->sum('total_price');
        $bySaldo = $orders->where('payment_method', 'saldo')->sum('total_price');
        $byCash = $orders->where('payment_method', 'cash')->sum('total_price');

        return view('penjual.laporan.index', compact(
            'orders', 'totalOrders', 'totalRevenue', 'bySaldo', 'byCash', 'startDate', 'endDate'
        ));
    }

    public function exportPdf(Request $request)
    {
        $standId = auth()->user()->stand_id;
        [$startDate, $endDate] = $this->getDateRange($request);
        $stand = auth()->user()->stand;

        $orders = $this->getOrders($standId, $startDate, $endDate);

        $totalOrders = $orders->count();
        $totalRevenue = $orders->sum('total_price');
        $bySaldo = $orders->where('payment_method', 'saldo')->sum('total_price');
        $byCash = $orders->where('payment_method', 'cash')->sum('total_price');

        $pdf = Pdf::loadView('penjual.laporan.pdf', compact(
            'orders', 'totalOrders', 'totalRevenue', 'bySaldo', 'byCash', 'startDate', 'endDate', 'stand'
        ));

        $filename = $startDate === $endDate
            ? "laporan-{$stand->name}-{$startDate}.pdf"
            : "laporan-{$stand->name}-{$startDate}_sd_{$endDate}.pdf";

        return $pdf->download($filename);
    }

    public function exportExcel(Request $request)
    {
        $standId = auth()->user()->stand_id;
        [$startDate, $endDate] = $this->getDateRange($request);
        $stand = auth()->user()->stand;

        $orders = $this->getOrders($standId, $startDate, $endDate);

        $totalOrders  = $orders->count();
        $totalRevenue = $orders->sum('total_price');
        $bySaldo      = $orders->where('payment_method', 'saldo')->sum('total_price');
        $byCash       = $orders->where('payment_method', 'cash')->sum('total_price');

        $filename = $startDate === $endDate
            ? "laporan-{$stand->name}-{$startDate}.xlsx"
            : "laporan-{$stand->name}-{$startDate}_sd_{$endDate}.xlsx";

        return Excel::download(
            new LaporanExport($stand, $startDate, $endDate, $orders, $totalOrders, $totalRevenue, $bySaldo, $byCash),
            $filename
        );
    }
}
