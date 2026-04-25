<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Menampilkan halaman ulasan untuk satu pesanan
    public function create(Order $order)
    {
        // Pastikan pesanan ini milik user & statusnya sudah selesai
        if ($order->user_id !== auth()->id() || $order->status !== 'pesanan selesai') {
            abort(403, 'Akses ditolak atau pesanan belum selesai.');
        }

        // Ambil barang-barang yang ada di pesanan ini
        $order->load('items.product');

        // Cek barang mana saja yang sudah diulas
        $reviewedProductIds = Review::where('order_id', $order->id)
                                    ->pluck('product_id')
                                    ->toArray();

        return view('reviews.create', compact('order', 'reviewedProductIds'));
    }

    // Menyimpan ulasan ke database
    public function store(Request $request, Order $order, Product $product)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Maks 2MB
        ]);

        if ($order->user_id !== auth()->id() || $order->status !== 'pesanan selesai') {
            abort(403);
        }

        // Cek agar tidak ulas 2 kali untuk produk yang sama di pesanan ini
        if (Review::where('order_id', $order->id)->where('product_id', $product->id)->exists()) {
            return back()->with('error', 'Produk ini sudah kamu ulas.');
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('reviews', 'public');
        }

        Review::create([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'order_id' => $order->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'image' => $imagePath,
        ]);

        return back()->with('success', 'Terima kasih! Ulasanmu untuk produk ini berhasil disimpan.');
    }
}