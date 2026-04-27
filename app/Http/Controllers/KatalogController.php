<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    // 1. Menampilkan Halaman Daftar Kategori
    public function categories()
    {
        // Ambil semua kategori beserta jumlah produk yang ada di dalamnya
        $categories = Category::withCount('products')->get();
        
        return view('kategori.index', compact('categories'));
    }

    // 2. Menampilkan Halaman Katalog & Pencarian (Bisa difilter per kategori)
    public function index(Request $request)
    {
        $query = Product::query();

        // Jika pelanggan mengklik salah satu kategori
        if ($request->has('kategori_id')) {
            $query->where('category_id', $request->kategori_id);
            $activeCategory = Category::find($request->kategori_id);
        } else {
            $activeCategory = null;
        }

        // Jika pelanggan mengetik di kolom pencarian
        if ($request->has('cari')) {
            $query->where('name', 'like', '%' . $request->cari . '%');
        }

        // TAHAP 3: Ambil produk terbaru, pastikan produk promo TAMPIL PERTAMA
        $products = $query->orderByRaw('discount_price IS NOT NULL DESC')
                          ->latest()
                          ->paginate(12);
        
        // Ambil kategori untuk ditampilkan di sidebar filter katalog
        $categories = Category::withCount('products')->get();

        return view('katalog.index', compact('products', 'categories', 'activeCategory'));
    }
}