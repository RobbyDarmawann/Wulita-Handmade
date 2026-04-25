<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    // Menampilkan halaman instruksi bayar
    public function show(Order $order)
    {
        // Pastikan hanya pemilik pesanan yang bisa melihat halaman ini
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('payment.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        if ($order->created_at->addHour()->isPast()) {
            $order->update(['status' => 'dibatalkan']);
            return back()->with('error', 'Waktu pembayaran sudah habis. Pesanan dibatalkan otomatis.');
        }

        if ($order->status !== 'menunggu pembayaran') {
            return back()->with('error', 'Pesanan ini sudah dibayar atau sedang diproses.');
        }

        $request->validate([
            'payment_receipt' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'payment_receipt.max' => 'Ukuran foto maksimal 2MB ya Kak!',
            'payment_receipt.image' => 'File yang diupload harus berupa gambar.',
        ]);

        if ($request->hasFile('payment_receipt')) {
            if ($order->payment_receipt) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($order->payment_receipt);
            }

            $path = $request->file('payment_receipt')->store('receipts', 'public');
            
            $order->update([
                'payment_receipt' => $path,
                'status' => 'dibayar' 
            ]);
        }

        return redirect()->route('dashboard')->with('success', 'Bukti pembayaran berhasil dikirim! Mohon tunggu verifikasi admin.');
    }
}