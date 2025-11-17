<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithCustomStartCell; 
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OrdersExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithColumnFormatting,
    WithStyles,
    WithStrictNullComparison,
    WithCustomStartCell 
{
    public function collection()
    {
        return Order::with('user')
            ->where('status', 'Completed')
            ->get();
    }

    /**
     * Tentukan sel awal data (mulai dari A4 agar A1–A3 bisa dipakai untuk judul)
     */
    public function startCell(): string
    {
        return 'A4';
    }

    public function map($order): array
    {
        return [
            $order->id,
            \PhpOffice\PhpSpreadsheet\Shared\Date::dateTimeToExcel($order->created_at),
            $order->user->name ?? 'Pengguna Dihapus',
            $order->total_price,
            $order->status,
        ];
    }

    public function headings(): array
    {
        return [
            'ORDER ID',
            'TANGGAL',
            'PELANGGAN',
            'TOTAL PEMBAYARAN',
            'STATUS',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_DATE_DDMMYYYY . ' h:mm',
            'D' => '#,##0',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // 1️⃣ Judul laporan di atas tabel
        $sheet->setCellValue('A1', 'LAPORAN PENJUALAN COMPLETED');
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        // 2️⃣ Tambahkan tanggal atau deskripsi di bawah judul
        $sheet->setCellValue('A2', 'Dihasilkan pada: ' . now()->format('d-m-Y H:i'));
        $sheet->mergeCells('A2:E2');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(11);

        // 3️⃣ Styling header (baris 4)
        $sheet->getStyle('A4:E4')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '10B981'], // hijau tua
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center',
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ]);

        // 4️⃣ Tambahkan border untuk seluruh data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle("A4:E{$lastRow}")
            ->getBorders()->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    }
}
