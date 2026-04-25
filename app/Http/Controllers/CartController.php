<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;

class CartController extends Controller
{
    // Tampilkan Halaman Keranjang
    public function index()
    {
        $cartItems = Cart::with('product')->where('user_id', auth()->id())->latest()->get();
        $total = $cartItems->sum(function($item) {
            return $item->price * $item->quantity;
        });

        return view('cart.index', compact('cartItems', 'total'));
    }

public function store(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $cartItem = Cart::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('variant_name', $request->variant_name)
            ->first();

if ($cartItem) {
            $cartItem->increment('quantity', $request->quantity);
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'variant_name' => $request->variant_name,
                'price' => $request->price ?? $product->price,
                'quantity' => $request->quantity, 
            ]);
        }

        return back()->with('success', 'Barang masuk keranjang! Silakan lanjut belanja.');
    }

    // Hapus Barang dari Keranjang
    public function destroy($id)
    {
        Cart::where('user_id', auth()->id())->where('id', $id)->delete();
        return back()->with('success', 'Barang dihapus dari keranjang.');
    }
}