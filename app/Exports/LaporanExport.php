<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanExport implements FromArray, WithTitle, WithStyles, WithColumnWidths
{
    protected Collection $orders;

    public function __construct(
        protected object $stand,
        protected string $startDate,
        protected string $endDate,
        Collection $orders,
        protected int $totalOrders,
        protected float $totalRevenue,
        protected float $bySaldo,
        protected float $byCash,
    ) {
        $this->orders = $orders;
    }

    public function array(): array
    {
        $periodLabel = $this->startDate === $this->endDate
            ? \Carbon\Carbon::parse($this->startDate)->translatedFormat('d F Y')
            : \Carbon\Carbon::parse($this->startDate)->translatedFormat('d F Y') . ' s/d ' . \Carbon\Carbon::parse($this->endDate)->translatedFormat('d F Y');

        $rows = [];

        // ── Title block ──────────────────────────────────────────────────
        $rows[] = ['Laporan Penjualan — ' . $this->stand->name, '', '', '', '', '', ''];
        $rows[] = [$periodLabel, '', '', '', '', '', ''];
        $rows[] = ['Dicetak pada: ' . now()->format('d/m/Y H:i'), '', '', '', '', '', ''];
        $rows[] = [];

        // ── Summary block ──────────────────────────────────────────────
        $rows[] = ['Ringkasan', '', '', '', '', '', ''];
        $rows[] = ['Total Pesanan', $this->totalOrders, '', '', '', '', ''];
        $rows[] = ['Total Pendapatan', 'Rp ' . number_format($this->totalRevenue, 0, ',', '.'), '', '', '', '', ''];
        $rows[] = ['Via Saldo', 'Rp ' . number_format($this->bySaldo, 0, ',', '.'), '', '', '', '', ''];
        $rows[] = ['Via Cash', 'Rp ' . number_format($this->byCash, 0, ',', '.'), '', '', '', '', ''];
        $rows[] = [];

        // ── Data table header ──────────────────────────────────────────
        $rows[] = ['No', 'Kode Pesanan', 'Nama Siswa', 'Metode', 'Status Bayar', 'Total', 'Tanggal & Waktu'];

        // ── Data rows ─────────────────────────────────────────────────
        foreach ($this->orders as $i => $order) {
            $rows[] = [
                $i + 1,
                $order->order_code,
                $order->user->name,
                ucfirst($order->payment_method),
                ucfirst($order->payment_status),
                'Rp ' . number_format($order->total_price, 0, ',', '.'),
                $order->created_at->format('d/m/Y H:i'),
            ];
        }

        if ($this->orders->isEmpty()) {
            $rows[] = ['Tidak ada data.', '', '', '', '', '', ''];
        }

        return $rows;
    }

    public function title(): string
    {
        return $this->startDate === $this->endDate
            ? 'Laporan ' . $this->startDate
            : 'Laporan ' . $this->startDate . ' sd ' . $this->endDate;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 24,
            'C' => 22,
            'D' => 12,
            'E' => 14,
            'F' => 18,
            'G' => 20,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = count($this->array()) + 1;
        $dataHeaderRow = 11; // rows: 3 title + 1 blank + 1 summary label + 4 summary + 1 blank + 1 header = 11

        // Title (row 1) — bold, large
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);

        // Summary label (row 5) — bold
        $sheet->getStyle('A5')->getFont()->setBold(true);

        // Data table header (row 11) — bold, background fill
        $sheet->getStyle('A' . $dataHeaderRow . ':G' . $dataHeaderRow)->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1A1A1A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Data rows — border
        if (!$this->orders->isEmpty()) {
            $sheet->getStyle('A' . ($dataHeaderRow + 1) . ':G' . ($dataHeaderRow + $this->orders->count()))->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color'       => ['rgb' => 'E5E5E5'],
                    ],
                ],
            ]);
        }

        return [];
    }
}
