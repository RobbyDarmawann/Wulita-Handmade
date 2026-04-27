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
        $month = (int) $request->input('month', Carbon::now()->month);
        $year = (int) $request->input('year', Carbon::now()->year);

        $completedOrders = Order::whereIn('status', ['pesanan selesai', 'selesai'])
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year);

        $totalIncome = (clone $completedOrders)->sum('total_price');
        $totalTransactions = (clone $completedOrders)->count();
        
        $totalProductsSold = OrderItem::whereHas('order', function($q) use ($month, $year) {
            $q->whereIn('status', ['pesanan selesai', 'selesai'])
              ->whereMonth('created_at', $month)
              ->whereYear('created_at', $year);
        })->sum('quantity');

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

        // ==========================================
        // TAHAP 5: QUERY TOP 5 PELANGGAN SULTAN
        // ==========================================
        $topCustomers = Order::with('user')
            ->select('user_id', DB::raw('SUM(total_price) as total_spent'), DB::raw('COUNT(id) as total_orders'))
            ->whereIn('status', ['pesanan selesai', 'selesai'])
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->whereNotNull('user_id')
            ->groupBy('user_id')
            ->orderByDesc('total_spent')
            ->take(5)
            ->get();

        $recentTransactions = (clone $completedOrders)
            ->with('items')
            ->latest()
            ->paginate(10);

        // Jangan lupa tambahkan $topCustomers di compact
        return view('admin.reports.index', compact(
            'totalIncome', 'totalTransactions', 'totalProductsSold', 
            'topProducts', 'topCustomers', 'recentTransactions', 
            'month', 'year'
        ));
    }

    public function exportExcel(Request $request)
    {
        $month = (int) $request->input('month', Carbon::now()->month);
        $year = (int) $request->input('year', Carbon::now()->year);
        
        $namaBulan = Carbon::create()->month($month)->translatedFormat('F');
        $filename = "Laporan_Penjualan_Wulita_{$namaBulan}_{$year}.xlsx";

        return Excel::download(new SalesReportExport($month, $year), $filename);
    }
}