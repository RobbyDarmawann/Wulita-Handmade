<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjangmu masih kosong.');
        }

        $subtotal = $cartItems->sum(function($item) {
            return $item->price * $item->quantity;
        });

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }
        $discountPercentage = 0;

        if ($user->membership_tier === 'silver') {
            $discountPercentage = 3;
        } elseif ($user->membership_tier === 'gold') {
            $discountPercentage = 5;
        }

        // Hitung nominal diskon
        $membershipDiscount = ($subtotal * $discountPercentage) / 100;

        return view('checkout.index', compact('cartItems', 'subtotal', 'membershipDiscount', 'discountPercentage'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'recipient_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'delivery_option' => 'required|in:diantar,diambil',
            'shipping_address' => 'required_if:delivery_option,diantar',
            'payment_method' => 'required|string',
        ]);

        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();
        if ($cartItems->isEmpty()) return back();

        $subtotal = $cartItems->sum(function($item) {
            return $item->price * $item->quantity;
        });

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }
        $discountPercentage = 0;

        if ($user->membership_tier === 'silver') {
            $discountPercentage = 3;
        } elseif ($user->membership_tier === 'gold') {
            $discountPercentage = 5;
        }

        $membershipDiscount = ($subtotal * $discountPercentage) / 100;
        
        // Ongkir
        $shippingCost = $request->delivery_option === 'diantar' ? 15000 : 0;
        
        // Total Akhir = Subtotal + Ongkir - Diskon Member
        $totalPrice = $subtotal + $shippingCost - $membershipDiscount;

        // DB Transaction
        DB::beginTransaction();
        try {
            // A. Buat Data Pesanan Utama
            $order = Order::create([
                'user_id' => Auth::id(),
                'recipient_name' => $request->recipient_name,
                'phone_number' => $request->phone_number,
                'shipping_address' => $request->delivery_option === 'diantar' ? $request->shipping_address : 'Diambil di Toko',
                'delivery_option' => $request->delivery_option,
                'shipping_cost' => $shippingCost,
                'membership_discount' => $membershipDiscount, // Simpan histori diskon ke DB
                'total_price' => $totalPrice, // Harga sudah otomatis terpotong!
                'payment_method' => $request->payment_method,
                'status' => 'menunggu pembayaran',
                'customer_notes' => $request->customer_notes,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'variant_name' => $item->variant_name,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                ]);

                $product = Product::find($item->product_id);
                if ($item->variant_name) {
                    $variant = $product->variants()->where('name', $item->variant_name)->first();
                    if ($variant) $variant->decrement('stock', $item->quantity);
                } else {
                    $product->decrement('stock', $item->quantity);
                }
            }

            Cart::where('user_id', Auth::id())->delete();

            DB::commit();

            return redirect()->route('payment.show', $order->id)->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage());
        }
    }
}