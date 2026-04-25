<?php

namespace App\Exports;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

// Menggunakan Interface Asli dari Maatwebsite Excel
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;

// Library Styling dari PhpSpreadsheet
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class SalesReportExport implements FromCollection, WithHeadings, WithMapping, WithCustomStartCell, WithEvents, ShouldAutoSize
{
    protected $month;
    protected $year;

    // 1. Menerima data bulan dan tahun dari Controller
    public function __construct($month, $year)
    {
        $this->month = $month;
        $this->year = $year;
    }

    /**
     * 2. Ambil data pesanan selesai (DIFILTER BERDASARKAN BULAN & TAHUN)
     */
    public function collection()
    {
        return Order::with('items')
            ->whereIn('status', ['pesanan selesai', 'selesai'])
            ->whereMonth('created_at', $this->month)
            ->whereYear('created_at', $this->year)
            ->latest()
            ->get();
    }

    public function startCell(): string
    {
        return 'A12';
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
            $order->total_price, // Dibiarkan berupa angka mentah agar bisa dijumlahkan otomatis di Excel
        ];
    }

    /**
     * MENGGAMBAR DASHBOARD (RINGKASAN & TOP 5)
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $namaBulan = Carbon::create()->month($this->month)->translatedFormat('F');

                // --- A. SETTING JUDUL LAPORAN ---
                $sheet->mergeCells('A1:E1');
                $sheet->setCellValue('A1', 'LAPORAN PENJUALAN WULITA HANDMADE');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->mergeCells('A2:E2');
                // Mengubah judul agar menampilkan periode filter
                $sheet->setCellValue('A2', "Periode: $namaBulan {$this->year}  |  Dicetak pada: " . \Carbon\Carbon::now()->format('d M Y, H:i'));
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // --- B. KALKULASI DATA RINGKASAN (DIFILTER BERDASARKAN BULAN & TAHUN) ---
                $orders = Order::whereIn('status', ['pesanan selesai', 'selesai'])
                    ->whereMonth('created_at', $this->month)
                    ->whereYear('created_at', $this->year)
                    ->get();
                    
                $totalIncome = $orders->sum('total_price');
                $totalTransactions = $orders->count();
                
                $totalProductsSold = OrderItem::whereHas('order', function($q) {
                    $q->whereIn('status', ['pesanan selesai', 'selesai'])
                      ->whereMonth('created_at', $this->month)
                      ->whereYear('created_at', $this->year);
                })->sum('quantity');

                $topProducts = OrderItem::select('product_name', DB::raw('SUM(quantity) as total_sold'))
                    ->whereHas('order', function($q) {
                        $q->whereIn('status', ['pesanan selesai', 'selesai'])
                          ->whereMonth('created_at', $this->month)
                          ->whereYear('created_at', $this->year);
                    })->groupBy('product_name')->orderByDesc('total_sold')->take(5)->get();

                // --- C. MENGGAMBAR KOTAK RINGKASAN PERFORMA (Kiri) ---
                $sheet->mergeCells('A4:B4');
                $sheet->setCellValue('A4', 'RINGKASAN PEMASUKAN');
                $sheet->setCellValue('A5', 'Total Pendapatan:');
                $sheet->setCellValue('B5', 'Rp ' . number_format($totalIncome, 0, ',', '.'));
                $sheet->setCellValue('A6', 'Total Transaksi:');
                $sheet->setCellValue('B6', $totalTransactions . ' Pesanan');
                $sheet->setCellValue('A7', 'Total Barang Terjual:');
                $sheet->setCellValue('B7', $totalProductsSold . ' Item');

                $sheet->getStyle('A4:B4')->getFont()->setBold(true)->getColor()->setARGB('FFFFFF');
                $sheet->getStyle('A4:B4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('D97706'); 
                $sheet->getStyle('A5:A7')->getFont()->setBold(true);
                $sheet->getStyle('A4:B7')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                // --- D. MENGGAMBAR KOTAK TOP 5 PRODUK (Kanan) ---
                $sheet->mergeCells('D4:E4');
                $sheet->setCellValue('D4', 'PRODUK PALING BANYAK DIBELI');
                $sheet->setCellValue('D5', 'Nama Produk');
                $sheet->setCellValue('E5', 'Terjual');

                $row = 6;
                foreach($topProducts as $prod) {
                    $sheet->setCellValue('D'.$row, $prod->product_name);
                    $sheet->setCellValue('E'.$row, $prod->total_sold . ' item');
                    $row++;
                }

                $sheet->getStyle('D4:E4')->getFont()->setBold(true)->getColor()->setARGB('FFFFFF');
                $sheet->getStyle('D4:E4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('059669');
                $sheet->getStyle('D5:E5')->getFont()->setBold(true)->getColor()->setARGB('000000');
                $sheet->getStyle('D5:E5')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('E5E7EB');
                
                $bottomRow = $row > 6 ? ($row - 1) : 6;
                $sheet->getStyle('D4:E' . $bottomRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                // --- E. MENGATUR TABEL RIWAYAT TRANSAKSI ---
                $highestRow = $sheet->getHighestRow();
                
                if ($highestRow >= 12) {
                    $sheet->getStyle('A12:E12')->getFont()->setBold(true)->getColor()->setARGB('FFFFFF');
                    $sheet->getStyle('A12:E12')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('2563EB');
                    
                    $sheet->getStyle('A12:E'.$highestRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                    $sheet->getStyle('A12:E'.$highestRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

                    // PENTING: Format kolom E (Pemasukan) menjadi tipe Accounting (Rupiah) agar bisa di-SUM di Excel
                    $sheet->getStyle('E13:E'.$highestRow)->getNumberFormat()->setFormatCode('Rp #,##0_-');
                }
            }
        ];
    }
}