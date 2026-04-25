<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Product; 
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Hitung Metrik Utama
        $totalRevenue = Order::whereIn('status', ['pesanan selesai', 'selesai', 'sedang_dikirim', 'dikemas', 'dibayar'])->sum('total_price');
        $totalOrders = Order::count();
        $pendingVerifications = Order::whereIn('status', ['dibayar', 'menunggu pembayaran'])->count(); 
        $totalCustomers = User::where('role', 'customer')->count();

        // 2. SIAPKAN DATA GRAFIK (Tren Omzet 7 Hari Terakhir)
        $chartDates = [];
        $chartData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $chartDates[] = $date->translatedFormat('d M');

            $dailyRevenue = Order::whereIn('status', ['pesanan selesai', 'selesai'])
                                ->whereDate('created_at', $date->toDateString())
                                ->sum('total_price');
            
            $chartData[] = $dailyRevenue;
        }

        // 3. Ambil 5 Pesanan Terbaru 
        $recentOrders = Order::latest()->take(5)->get();

        // 4. PERBAIKAN FITUR LOW STOCK ALERT (Menggunakan PHP Collection Filter)
        $lowStockItems = Product::with('variants')->get()->filter(function ($product) {
            // Jika produk punya varian, cek apakah ada varian yang stoknya di bawah 5
            if ($product->variants->count() > 0) {
                return $product->variants->where('stock', '<', 5)->count() > 0;
            }
            // Jika produk tidak punya varian, cek stok utamanya
            return $product->stock < 5;
        })->take(5);

        return view('admin.dashboard', compact(
            'totalRevenue', 
            'totalOrders', 
            'pendingVerifications', 
            'totalCustomers', 
            'recentOrders',
            'chartDates',
            'chartData',
            'lowStockItems'
        ));
    }
}