<?php

namespace App\Exports;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;

use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SalesReportExport implements FromCollection, WithHeadings, WithMapping, WithCustomStartCell, WithEvents, ShouldAutoSize
{
    protected $month;
    protected $year;

    public function __construct($month, $year)
    {
        $this->month = $month;
        $this->year = $year;
    }

    public function collection()
    {
        return Order::with('items')
            ->whereIn('status', ['pesanan selesai', 'selesai'])
            ->whereMonth('created_at', $this->month)
            ->whereYear('created_at', $this->year)
            ->latest()
            ->get();
    }

    // Mengubah titik awal tabel transaksi ke baris 19 agar ada ruang untuk Ringkasan di atasnya
    public function startCell(): string
    {
        return 'A19';
    }

    public function headings(): array
    {
        return [
            'ID Pesanan',
            'Tanggal Transaksi',
            'Nama Pelanggan',
            'Rincian Barang',
            'Pemasukan'
        ];
    }

    public function map($order): array
    {
        $items = $order->items->map(function($item) {
            return $item->quantity . 'x ' . $item->product_name;
        })->implode(', ');

        return [
            '#ORD-' . $order->id,
            $order->created_at->format('d M Y H:i'),
            $order->recipient_name . ' (' . strtoupper($order->delivery_option) . ')',
            $items,
            (float) $order->total_price, // Wajib di-cast ke float agar terbaca sebagai angka oleh Excel
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $namaBulan = Carbon::create()->month($this->month)->translatedFormat('F');

                // --- 1. JUDUL UTAMA ---
                $sheet->mergeCells('A1:E1');
                $sheet->setCellValue('A1', 'LAPORAN PENJUALAN WULITA HANDMADE');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->mergeCells('A2:E2');
                $sheet->setCellValue('A2', "Periode: $namaBulan {$this->year}  |  Dicetak pada: " . \Carbon\Carbon::now()->format('d M Y, H:i'));
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // --- DATA ---
                $orders = Order::whereIn('status', ['pesanan selesai', 'selesai'])
                    ->whereMonth('created_at', $this->month)
                    ->whereYear('created_at', $this->year)
                    ->get();
                $totalIncome = $orders->sum('total_price');
                $totalTransactions = $orders->count();
                $totalProductsSold = OrderItem::whereHas('order', function($q) {
                    $q->whereIn('status', ['pesanan selesai', 'selesai'])
                      ->whereMonth('created_at', $this->month)->whereYear('created_at', $this->year);
                })->sum('quantity');
                $topProducts = OrderItem::select('product_name', DB::raw('SUM(quantity) as total_sold'))
                    ->whereHas('order', function($q) {
                        $q->whereIn('status', ['pesanan selesai', 'selesai'])
                          ->whereMonth('created_at', $this->month)->whereYear('created_at', $this->year);
                    })->groupBy('product_name')->orderByDesc('total_sold')->take(5)->get();

                // --- 2. KOTAK RINGKASAN (Baris 4-7) ---
                $sheet->mergeCells('A4:E4');
                $sheet->setCellValue('A4', 'RINGKASAN PEMASUKAN');
                $sheet->setCellValue('A5', 'Total Pendapatan:'); $sheet->setCellValue('B5', (float)$totalIncome);
                $sheet->setCellValue('A6', 'Total Transaksi:'); $sheet->setCellValue('B6', $totalTransactions . ' Pesanan');
                $sheet->setCellValue('A7', 'Total Barang Terjual:'); $sheet->setCellValue('B7', $totalProductsSold . ' Item');

                $sheet->getStyle('A4:E4')->getFont()->setBold(true)->getColor()->setARGB('FFFFFF');
                $sheet->getStyle('A4:E4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('D97706'); 
                $sheet->getStyle('A5:A7')->getFont()->setBold(true);
                $sheet->getStyle('B5')->getNumberFormat()->setFormatCode('Rp #,##0_-');
                $sheet->getStyle('A4:E7')->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THIN);

                // --- 3. KOTAK TOP PRODUK (Baris 10-15) ---
                $sheet->mergeCells('A10:E10');
                $sheet->setCellValue('A10', 'TOP 5 PRODUK PALING BANYAK DIBELI');
                
                $sheet->setCellValue('A11', 'Rank'); 
                $sheet->mergeCells('B11:D11'); $sheet->setCellValue('B11', 'Nama Produk');
                $sheet->setCellValue('E11', 'Jumlah Terjual');

                $sheet->getStyle('A10:E10')->getFont()->setBold(true)->getColor()->setARGB('FFFFFF');
                $sheet->getStyle('A10:E10')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('059669');
                $sheet->getStyle('A11:E11')->getFont()->setBold(true);
                $sheet->getStyle('A11:E11')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('E5E7EB');

                $row = 12;
                foreach($topProducts as $idx => $prod) {
                    $sheet->setCellValue('A'.$row, '#' . ($idx + 1));
                    $sheet->mergeCells('B'.$row.':D'.$row); $sheet->setCellValue('B'.$row, $prod->product_name);
                    $sheet->setCellValue('E'.$row, $prod->total_sold . ' item');
                    $row++;
                }
                $sheet->getStyle('A10:E' . ($row-1))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                $sheet->getStyle('A11:A' . ($row-1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('E11:E' . ($row-1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // --- 4. FORMAT TABEL TRANSAKSI (Baris 18 ke bawah) ---
                $highestRow = $sheet->getHighestRow();
                $sheet->mergeCells('A18:E18');
                $sheet->setCellValue('A18', 'RIWAYAT TRANSAKSI');
                $sheet->getStyle('A18:E18')->getFont()->setBold(true)->getColor()->setARGB('FFFFFF');
                $sheet->getStyle('A18:E18')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('2563EB');
                
                if ($highestRow >= 19) {
                    $sheet->getStyle('A19:E19')->getFont()->setBold(true);
                    $sheet->getStyle('A19:E19')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('E5E7EB');
                    $sheet->getStyle('A18:E'.$highestRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                    $sheet->getStyle('E20:E'.$highestRow)->getNumberFormat()->setFormatCode('Rp #,##0_-');
                }

                // --- 5. TABEL PELANGGAN SULTAN ---
                $topCustomers = Order::with('user')
                    ->select('user_id', DB::raw('SUM(total_price) as spent'), DB::raw('COUNT(id) as count'))
                    ->whereIn('status', ['pesanan selesai', 'selesai'])
                    ->whereMonth('created_at', $this->month)->whereYear('created_at', $this->year)
                    ->whereNotNull('user_id')->groupBy('user_id')->orderByDesc('spent')->take(5)->get();

                $sultanStartRow = $highestRow + 3;
                $sheet->mergeCells("A{$sultanStartRow}:E{$sultanStartRow}");
                $sheet->setCellValue("A{$sultanStartRow}", 'TOP 5 PELANGGAN SULTAN BULAN INI (VIP)');
                $sheet->getStyle("A{$sultanStartRow}:E{$sultanStartRow}")->getFont()->setBold(true)->getColor()->setARGB('FFFFFF');
                $sheet->getStyle("A{$sultanStartRow}:E{$sultanStartRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('047857');

                $sultanHeaderRow = $sultanStartRow + 1;
                $sheet->setCellValue("A{$sultanHeaderRow}", 'Rank');
                $sheet->mergeCells("B{$sultanHeaderRow}:C{$sultanHeaderRow}"); $sheet->setCellValue("B{$sultanHeaderRow}", 'Nama & Kontak');
                $sheet->setCellValue("D{$sultanHeaderRow}", 'Total Transaksi');
                $sheet->setCellValue("E{$sultanHeaderRow}", 'Total Belanja');

                $sheet->getStyle("A{$sultanHeaderRow}:E{$sultanHeaderRow}")->getFont()->setBold(true);
                $sheet->getStyle("A{$sultanHeaderRow}:E{$sultanHeaderRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('D1FAE5');

                $sultanDataRow = $sultanHeaderRow + 1;
                foreach($topCustomers as $index => $customer) {
                    $sheet->setCellValue("A{$sultanDataRow}", '#' . ($index + 1));
                    $sheet->mergeCells("B{$sultanDataRow}:C{$sultanDataRow}");
                    $contact = ($customer->user->name ?? 'Tamu') . ($customer->user->phone_number ? ' (WA: ' . $customer->user->phone_number . ')' : '');
                    $sheet->setCellValue("B{$sultanDataRow}", $contact);
                    $sheet->setCellValue("D{$sultanDataRow}", $customer->count . 'x Beli');
                    $sheet->setCellValue("E{$sultanDataRow}", (float)$customer->spent);
                    $sheet->getStyle("E{$sultanDataRow}")->getNumberFormat()->setFormatCode('Rp #,##0_-');
                    $sultanDataRow++;
                }

                $sultanLastRow = $sultanDataRow - 1;
                if ($sultanLastRow >= $sultanHeaderRow) {
                    $sheet->getStyle("A{$sultanStartRow}:E{$sultanLastRow}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                    $sheet->getStyle("A{$sultanHeaderRow}:A{$sultanLastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("D{$sultanHeaderRow}:D{$sultanLastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
            }
        ];
    }
}