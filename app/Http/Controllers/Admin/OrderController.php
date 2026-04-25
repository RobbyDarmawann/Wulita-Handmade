<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // 1. Menampilkan Semua Daftar Pesanan (DENGAN FILTER & PENCARIAN)
    public function index(Request $request)
    {
        // Inisiasi query builder
        $query = Order::with('user')->latest();

        // Fitur Pencarian: Berdasarkan ID Pesanan atau Nama Penerima
        if ($request->filled('search')) {
            $search = $request->search;
            
            $query->where(function($q) use ($search) {
                // Membersihkan teks jika admin mencari dengan format "#ORD-1"
                $cleanId = str_replace(['#ORD-', '#ord-', '#'], '', $search);
                
                $q->where('id', 'like', "%{$cleanId}%")
                  ->orWhere('recipient_name', 'like', "%{$search}%");
            });
        }

        // Fitur Filter: Berdasarkan Status Pesanan
        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        // Gunakan pagination (15 data per halaman) agar rapi, dan tempelkan parameter filternya
        $orders = $query->paginate(15)->appends($request->all());

        return view('admin.orders.index', compact('orders'));
    }

    // 2. Menampilkan Detail 1 Pesanan
    public function show(Order $order)
    {
        $order->load(['items.product', 'user']);
        return view('admin.orders.show', compact('order'));
    }

    // 3. Update Status Pesanan
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:menunggu pembayaran,dibayar,dikemas,sedang_dikirim,siap_diambil,pesanan selesai'
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui!');
    }
}