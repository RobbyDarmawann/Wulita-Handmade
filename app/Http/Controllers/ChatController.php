<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Product;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $product = null;
        $draftPesan = ''; // Siapkan wadah kosong untuk draf pesan

        // Jika pelanggan nge-klik tombol "Tanya" dari halaman Detail Produk
        if ($request->has('product_id')) {
            $product = Product::find($request->product_id);
            if ($product) {
                // Buat teks otomatisnya di sini
                $draftPesan = 'Halo min, apakah produk ini masih bisa di-custom?';
            }
        }

        // Ambil riwayat chat khusus pelanggan ini saja
        $messages = Message::with('product')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'asc')
            ->get();

        // Tampilkan halamannya, jangan lupa bawa $draftPesan
        return view('chat.index', compact('messages', 'product', 'draftPesan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'product_id' => 'nullable|exists:products,id', // Tambahkan validasi agar aman
        ]);

        // Simpan pesan ke database
        Message::create([
            'user_id' => auth()->id(),
            'product_id' => $request->product_id, // Biar admin tahu nanya produk apa
            'is_from_admin' => false, // FALSE karena ini pesan dari pelanggan
            'message' => $request->message,
        ]);

        // Muat ulang halaman (hilangkan query string product_id agar draf kembali kosong)
        return redirect()->route('chat.index'); 
    }
}