<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    // 1. Tampilkan Halaman Form Checkout
    public function index()
    {
        $cartItems = Cart::with('product')->where('user_id', auth()->id())->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjangmu masih kosong.');
        }

        $subtotal = $cartItems->sum(function($item) {
            return $item->price * $item->quantity;
        });

        return view('checkout.index', compact('cartItems', 'subtotal'));
    }

    // 2. Proses Pembuatan Pesanan
    public function store(Request $request)
    {
        $request->validate([
            'recipient_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'delivery_option' => 'required|in:diantar,diambil',
            'shipping_address' => 'required_if:delivery_option,diantar',
            'payment_method' => 'required|string',
        ]);

        $cartItems = Cart::with('product')->where('user_id', auth()->id())->get();
        if ($cartItems->isEmpty()) return back();

        $subtotal = $cartItems->sum(function($item) {
            return $item->price * $item->quantity;
        });

        // Misal ongkir tetap Rp 15.000 jika diantar, gratis jika diambil
        $shippingCost = $request->delivery_option === 'diantar' ? 15000 : 0;
        $totalPrice = $subtotal + $shippingCost;

        // Gunakan DB Transaction agar aman. Jika gagal di tengah jalan, dibatalkan semua.
        DB::beginTransaction();
        try {
            // A. Buat Data Pesanan Utama
            $order = Order::create([
                'user_id' => auth()->id(),
                'recipient_name' => $request->recipient_name,
                'phone_number' => $request->phone_number,
                'shipping_address' => $request->delivery_option === 'diantar' ? $request->shipping_address : 'Diambil di Toko',
                'delivery_option' => $request->delivery_option,
                'shipping_cost' => $shippingCost,
                'total_price' => $totalPrice,
                'payment_method' => $request->payment_method,
                'status' => 'menunggu pembayaran',
                'customer_notes' => $request->customer_notes,
                // created_at otomatis tersimpan, ini yang jadi patokan 1 jam nanti!
            ]);

            // B. Pindahkan Barang dari Keranjang ke Order Item & Kurangi Stok
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'variant_name' => $item->variant_name,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                ]);

                // Kurangi Stok Produk (Sementara ditahan dulu karena sudah dipesan)
                $product = Product::find($item->product_id);
                if ($item->variant_name) {
                    $variant = $product->variants()->where('name', $item->variant_name)->first();
                    if ($variant) $variant->decrement('stock', $item->quantity);
                } else {
                    $product->decrement('stock', $item->quantity);
                }
            }

            // C. Kosongkan Keranjang Belanja Pelanggan
            Cart::where('user_id', auth()->id())->delete();

            DB::commit();

            // D. Lempar ke halaman Pembayaran (Upload Bukti & Hitung Mundur)
            return redirect()->route('payment.show', $order->id)->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage());
        }
    }
}