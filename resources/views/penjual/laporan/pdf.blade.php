<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Harian - {{ $stand->name }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        h1 { font-size: 18px; margin-bottom: 5px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .summary { margin-bottom: 20px; }
        .summary td { padding: 4px 8px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        table.data th { background: #f5f5f5; font-weight: bold; }
        .text-right { text-align: right; }
        .footer { margin-top: 20px; text-align: center; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Penjualan - {{ $stand->name }}</h1>
        @if($startDate === $endDate)
            <p>Tanggal: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }}</p>
        @else
            <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</p>
        @endif
    </div>

    <table class="summary">
        <tr><td><strong>Total Pesanan:</strong></td><td>{{ $totalOrders }}</td></tr>
        <tr><td><strong>Total Pendapatan:</strong></td><td>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td></tr>
        <tr><td><strong>Via Saldo:</strong></td><td>Rp {{ number_format($bySaldo, 0, ',', '.') }}</td></tr>
        <tr><td><strong>Via Cash:</strong></td><td>Rp {{ number_format($byCash, 0, ',', '.') }}</td></tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Pesanan</th>
                <th>Siswa</th>
                <th>Metode</th>
                <th>Status</th>
                <th class="text-right">Total</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $i => $order)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $order->order_code }}</td>
                <td>{{ $order->user->name }}</td>
                <td>{{ ucfirst($order->payment_method) }}</td>
                <td>{{ ucfirst($order->order_status) }}</td>
                <td class="text-right">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        E-Canteen System &copy; {{ date('Y') }} — Dicetak pada {{ now()->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>
