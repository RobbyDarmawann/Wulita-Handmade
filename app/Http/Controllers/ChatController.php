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
        $draftPesan = ''; 

        if ($request->has('product_id')) {
            $product = Product::find($request->product_id);
            if ($product) {
                $draftPesan = 'Halo min, apakah produk ini masih bisa di-custom?';
            }
        }

        $isEscalated = Message::where('user_id', auth()->id())->where('is_escalated', true)->exists();

        $messages = Message::with('product')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'asc')
            ->get();

        return view('chat.index', compact('messages', 'product', 'draftPesan', 'isEscalated'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'product_id' => 'nullable|exists:products,id',
        ]);

        $isEscalated = Message::where('user_id', auth()->id())->where('is_escalated', true)->exists();

        // 1. Simpan Pesan Pelanggan
        Message::create([
            'user_id' => auth()->id(),
            'product_id' => $request->product_id, 
            'is_from_admin' => false, 
            'sender' => 'user', 
            'message' => $request->message,
            'is_escalated' => $isEscalated,
        ]);

        // 2. LOGIKA BOT PINTAR
        if (!$isEscalated) {
            $botReply = $this->generateBotReply($request->message, $request->product_id);
            
            sleep(1); // Jeda 1 detik agar terasa natural

            Message::create([
                'user_id' => auth()->id(),
                'product_id' => $request->product_id,
                'is_from_admin' => true, 
                'sender' => 'bot', 
                'message' => $botReply,
                'is_escalated' => false,
            ]);
        }

        return redirect()->route('chat.index'); 
    }

    public function escalate()
    {
        Message::where('user_id', auth()->id())->update(['is_escalated' => true]);

        Message::create([
            'user_id' => auth()->id(),
            'is_from_admin' => true,
            'sender' => 'system',
            'message' => 'Tentu kak! Mohon tunggu sebentar ya, Admin Wulita akan segera merespons pesanmu. 👩‍💻',
            'is_escalated' => true,
        ]);

        return back();
    }

    // ==========================================
    // OTAK BOT (REGEX INTENT CLASSIFICATION)
    // ==========================================
    private function generateBotReply($message, $productId)
    {
        // 1. Normalisasi Teks (Kecilkan huruf & hapus tanda baca agar lebih mudah dibaca sistem)
        $text = strtolower($message);
        $text = preg_replace('/[^\w\s]/', '', $text); 
        
        $product = $productId ? Product::find($productId) : null;

        // INTENT 1: SAPAAN (Greeting)
        if (preg_match('/\b(halo|hi|hai|min|admin|permisi|pagi|siang|sore|malam)\b/', $text) && str_word_count($text) <= 3) {
            return "Halo kak! 👋 Selamat datang di layanan Wulita Care. Ada yang bisa Bot bantu jawab seputar produk, stok, atau pengiriman?";
        }

        // INTENT 2: TANYA STOK & KETERSEDIAAN
        if (preg_match('/\b(ready|ada|stok|sisa|masih|habis|kosong|pesan)\b/', $text)) {
            if ($product) {
                if ($product->stock > 0) {
                    return "Halo kak! Kabar baik, **{$product->name}** saat ini masih ready dengan sisa stok **{$product->stock} pcs**. Silakan langsung di-checkout sebelum kehabisan ya! ✨";
                }
                return "Yah sayang sekali kak, untuk **{$product->name}** saat ini sedang habis/kosong. 🥺 Kakak bisa cek etalase kami untuk melihat produk Wulita lainnya ya!";
            }
            return "Halo kak! Untuk mengecek stok, boleh sebutkan nama produknya atau klik tombol chat langsung dari halaman produk yang kakak maksud? 😊";
        }

        // INTENT 3: TANYA BAHAN / MATERIAL
        if (preg_match('/\b(bahan|material|terbuat|kain|benang|kualitas)\b/', $text)) {
            if ($product) {
                return "Halo kak! Produk **{$product->name}** kami dibuat dengan material berkualitas tinggi.\n\nBerikut detailnya:\n" . $product->description . "\n\nAda lagi yang ingin ditanyakan? 😊";
            }
            return "Halo kak! Bahan kerajinan kami bervariasi. Boleh infokan produk mana yang ingin kakak ketahui detail bahannya?";
        }

        // INTENT 4: TANYA UKURAN / DIMENSI
        if (preg_match('/\b(ukuran|panjang|lebar|besar|kecil|size|dimensi)\b/', $text)) {
            if ($product) {
                return "Halo kak! Untuk informasi ukuran **{$product->name}** sudah kami cantumkan di deskripsi ya:\n\n" . $product->description . "\n\nJika butuh ukuran spesifik/custom, silakan hubungi Admin. 😉";
            }
            return "Halo kak! Boleh infokan produk mana yang ingin kakak ketahui detail ukurannya?";
        }

        // INTENT 5: TANYA PENGIRIMAN & ONGKIR
        if (preg_match('/\b(kirim|kapan|ongkir|kurir|lama|sampai|dikirim|lokasi)\b/', $text)) {
            return "Halo kak! 🚚 Untuk pengiriman:\n- Pesanan sebelum jam 15.00 akan dikirim **hari ini juga**.\n- Kami menggunakan **Kurir Internal Wulita** untuk area lokal (Gratis ambil di toko atau tambah ongkir Rp 15.000 untuk diantar).\n\nCepat, aman, dan langsung sampai depan rumah! ✨";
        }

        // INTENT 6: TANYA CUSTOM / REQUEST KHUSUS
        if (preg_match('/\b(custom|request|ganti|pesan khusus|beda warna|tambah|namanya)\b/', $text)) {
            return "Wah, untuk pemesanan *custom* (request warna/nama/ukuran khusus), kakak harus berdiskusi langsung dengan Admin kami agar hasilnya sesuai keinginan kakak. 🎨\n\nSilakan klik tombol **Chat dengan Admin** di bawah ini ya! 👇";
        }

        // FALLBACK: JIKA BOT TIDAK MENGERTI
        return "Hmm, Bot Wulita sepertinya kurang paham dengan pertanyaan kakak (maaf ya, Bot masih terus belajar 🥺).\n\nAgar lebih jelas dan akurat, silakan klik tombol **Chat dengan Admin** di bawah ini agar dibantu langsung oleh tim kami!";
    }
}