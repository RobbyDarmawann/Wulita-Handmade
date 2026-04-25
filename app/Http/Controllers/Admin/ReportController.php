<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Exports\SalesReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil filter dari request, pastikan di-cast ke (int) agar tidak error di Carbon
        $month = (int) $request->input('month', Carbon::now()->month);
        $year = (int) $request->input('year', Carbon::now()->year);

        // 2. Query dasar: Pesanan selesai & difilter berdasarkan bulan dan tahun
        $completedOrders = Order::whereIn('status', ['pesanan selesai', 'selesai'])
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year);

        // 3. Laporan Pemasukan & Penjualan (Filtered)
        $totalIncome = (clone $completedOrders)->sum('total_price');
        $totalTransactions = (clone $completedOrders)->count();
        
        $totalProductsSold = OrderItem::whereHas('order', function($q) use ($month, $year) {
            $q->whereIn('status', ['pesanan selesai', 'selesai'])
              ->whereMonth('created_at', $month)
              ->whereYear('created_at', $year);
        })->sum('quantity');

        // 4. Laporan Barang Paling Banyak Dibeli (Top 5) (Filtered)
        $topProducts = OrderItem::select('product_name', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(price * quantity) as total_revenue'))
            ->whereHas('order', function($q) use ($month, $year) {
                $q->whereIn('status', ['pesanan selesai', 'selesai'])
                  ->whereMonth('created_at', $month)
                  ->whereYear('created_at', $year);
            })
            ->groupBy('product_name')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        // 5. Laporan Transaksi Terakhir (Filtered)
        $recentTransactions = (clone $completedOrders)
            ->with('items')
            ->latest()
            ->paginate(10);

        // 6. Lempar semua data ke View, termasuk $month dan $year yang sedang aktif
        return view('admin.reports.index', compact(
            'totalIncome', 
            'totalTransactions', 
            'totalProductsSold', 
            'topProducts', 
            'recentTransactions', 
            'month', 
            'year'
        ));
    }

    public function exportExcel(Request $request)
    {
        // 1. Tangkap filter bulan dan tahun saat tombol export ditekan
        $month = (int) $request->input('month', Carbon::now()->month);
        $year = (int) $request->input('year', Carbon::now()->year);
        
        // 2. Buat nama file dinamis sesuai periode (Misal: Laporan_Penjualan_Wulita_April_2026.xlsx)
        $namaBulan = Carbon::create()->month($month)->translatedFormat('F');
        $filename = "Laporan_Penjualan_Wulita_{$namaBulan}_{$year}.xlsx";

        // 3. Download Excel dengan mengirim parameter bulan dan tahun ke class Export
        return Excel::download(new SalesReportExport($month, $year), $filename);
    }
}