<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $cleanId = str_replace(['#ORD-', '#ord-', '#'], '', $search);
                $q->where('id', 'like', "%{$cleanId}%")
                  ->orWhere('recipient_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(15)->appends($request->all());

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['items.product', 'user']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:menunggu pembayaran,dibayar,dikemas,sedang_dikirim,siap_diambil,pesanan selesai'
        ]);

        $oldStatus = $order->status;

        $order->update([
            'status' => $request->status
        ]);

        // ==========================================
        // TAHAP 5: OTOMATIS KIRIM WHATSAPP FONNTE
        // ==========================================
        // Jika statusnya berubah menjadi "sedang_dikirim", jalankan fungsi kirim WA
        if ($oldStatus !== 'sedang_dikirim' && $request->status === 'sedang_dikirim') {
            $this->sendWhatsAppNotification($order);
        }

        // TAHAP 2: LOGIKA TIER (Tetap Dipertahankan)
        if ($request->status === 'pesanan selesai') {
            $user = $order->user;
            
            if ($user) {
                $completedOrders = $user->orders()->where('status', 'pesanan selesai')->count();
                $newTier = 'bronze'; 
                
                if ($completedOrders >= 11 && $completedOrders <= 30) {
                    $newTier = 'silver';
                } elseif ($completedOrders > 30) {
                    $newTier = 'gold';
                }

                if ($user->membership_tier !== $newTier) {
                    $user->update(['membership_tier' => $newTier]);
                }
            }
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    private function sendWhatsAppNotification($order)
    {
        $token = 'KogqmVwJM1ePTqjTXqV8'; 
        
        $target = $order->phone_number;
        $name = $order->recipient_name;
        $orderId = $order->id;

        $message = "Halo *$name*! 👋\n\nPesanan kamu dengan nomor *#ORD-$orderId* sudah kami kemas dan sekarang *sedang dalam perjalanan diantar langsung oleh Kurir Wulita*. 🚚✨\n\nMohon ditunggu di lokasi ya kak! Terima kasih sudah belanja di Wulita Handmade.";

        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://api.fonnte.com/send',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => array(
            'target' => $target,
            'message' => $message,
            'countryCode' => '62', 
          ),
          CURLOPT_HTTPHEADER => array(
            "Authorization: $token"
          ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
    }
}