<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index(Request $request) 
    {
        $categories = Category::all();
        $promoProducts = Product::with('variants')->where('is_promo', true)->latest()->take(4)->get();
        $query = Product::with('variants', 'category')->latest();

        if ($request->filled('cari')) {
            $query->where('name', 'like', '%' . $request->cari . '%')
                  ->orWhere('description', 'like', '%' . $request->cari . '%');
        }

        if ($request->filled('kategori')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->kategori);
            });
        }

        if ($request->filled('promo')) {
            $query->where('is_promo', true);
        }
        $latestProducts = $query->get();

        return view('welcome', compact('categories', 'promoProducts', 'latestProducts'));
    }

    public function show($slug)
    {
        // 1. Ambil produk beserta varian, kategori, dan ULASAN (reviews)
        // Kita tetap me-load 'reviews.user' agar daftar ulasan dari pelanggan lain tetap muncul
        $product = Product::with(['variants', 'category', 'reviews.user'])->where('slug', $slug)->firstOrFail();
        
        // 2. Ambil produk terkait
        $relatedProducts = Product::where('category_id', $product->category_id)
                                  ->where('id', '!=', $product->id)
                                  ->take(4)
                                  ->get();

        // Tidak perlu mengecek status pesanan lagi di sini karena form ulasan ada di Dashboard
        return view('product-detail', compact('product', 'relatedProducts'));
    }
}