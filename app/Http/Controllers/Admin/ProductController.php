<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
public function index(Request $request)
{
    $query = Product::with('category');

    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    if ($request->filled('category')) {
        $query->where('category_id', $request->category);
    }

    if ($request->filled('stock_status')) {
        if ($request->stock_status === 'habis') {
            $query->where('stock', '<=', 0);
        } elseif ($request->stock_status === 'tersedia') {
            $query->where('stock', '>', 0);
        }
    }

    $products = $query->latest()->paginate(10)->withQueryString();
    
    $categories = Category::all();

    return view('admin.products.index', compact('products', 'categories'));
}
    
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:products,name',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric',
            'description' => 'required',
            'image' => 'nullable|image|max:50000',
            'variants' => 'nullable|array', 
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product = Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'stock' => 0,
            'image' => $imagePath,
            'is_promo' => $request->has('is_promo'),
        ]);
        
        $totalVariantStock = 0;
        $hasVariants = false;

        // Ambil data variants dari request secara langsung
        if ($request->has('variants')) {
            // PERBAIKAN: Gunakan $index untuk melacak posisi gambar
            foreach ($request->variants as $index => $variantData) {
                if (!empty($variantData['name'])) {
                    $hasVariants = true;
                    $stock = (int)($variantData['stock'] ?? 0);
                    $totalVariantStock += $stock; 

                    $variantImagePath = null;
                    
                    // PERBAIKAN: Cara benar mendeteksi file di dalam Array Laravel
                    if ($request->hasFile("variants.{$index}.image")) {
                        $variantImagePath = $request->file("variants.{$index}.image")->store('variants', 'public');
                    }

                    $variantPrice = $request->price; 
                    if (isset($variantData['price']) && trim($variantData['price']) !== '') {
                        $variantPrice = (int) preg_replace('/[^0-9]/', '', $variantData['price']);
                    }

                    $product->variants()->create([
                        'name' => $variantData['name'],
                        'price' => $variantPrice,
                        'stock' => $stock,
                        'image' => $variantImagePath, 
                    ]);
                }
            }
        }

        if ($hasVariants) {
            $product->update(['stock' => $totalVariantStock]);
        } else {
            $product->update(['stock' => $request->stock ?? 0]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $product->load('variants'); 
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:products,name,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:50000',
            'variants' => 'nullable|array', 
        ]);

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'is_promo' => $request->has('is_promo'),
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $product->update([
                'image' => $request->file('image')->store('products', 'public')
            ]);
        }

        $totalVariantStock = 0;
        $hasVariants = false;

        if ($request->has('variants')) {
            // PERBAIKAN: Gunakan $index untuk melacak posisi gambar
            foreach ($request->variants as $index => $variantData) {
                if (empty($variantData['name'])) continue;

                $hasVariants = true;
                $currentVariantStock = (int)($variantData['stock'] ?? 0);
                $totalVariantStock += $currentVariantStock; 

                $variantPrice = $request->price; 
                if (isset($variantData['price']) && trim($variantData['price']) !== '') {
                    $variantPrice = (int) preg_replace('/[^0-9]/', '', $variantData['price']);
                }
                
                $variantImagePath = null;

                if (!empty($variantData['id'])) {
                    $variant = $product->variants()->find($variantData['id']);
                    
                    if ($variant) {
                        $variantImagePath = $variant->image;
                        
                        // PERBAIKAN: Cara benar mendeteksi file di dalam Array Laravel (Update)
                        if ($request->hasFile("variants.{$index}.image")) {
                            if ($variantImagePath) Storage::disk('public')->delete($variantImagePath);
                            $variantImagePath = $request->file("variants.{$index}.image")->store('variants', 'public');
                        }

                        $variant->update([
                            'name' => $variantData['name'],
                            'price' => $variantPrice, 
                            'stock' => $currentVariantStock,
                            'image' => $variantImagePath,
                        ]);
                    }
                } 
                else {
                    // PERBAIKAN: Cara benar mendeteksi file di dalam Array Laravel (Varian Baru di halaman Edit)
                    if ($request->hasFile("variants.{$index}.image")) {
                        $variantImagePath = $request->file("variants.{$index}.image")->store('variants', 'public');
                    }

                    $product->variants()->create([
                        'name' => $variantData['name'],
                        'price' => $variantPrice, 
                        'stock' => $currentVariantStock,
                        'image' => $variantImagePath,
                    ]);
                }
            }
        }

        if ($hasVariants) {
            $product->update(['stock' => $totalVariantStock]);
        } else {
            $product->update(['stock' => $request->stock ?? 0]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Data produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        foreach ($product->variants as $variant) {
            if ($variant->image) {
                Storage::disk('public')->delete($variant->image);
            }
        }

        $product->delete();

        return back()->with('success', 'Produk dan semua variannya berhasil dihapus permanen!');
    }
}