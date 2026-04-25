<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Saya - Wulita Handmade</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAFAFA] text-gray-800 antialiased">
    
    <x-navbar />

    <main class="max-w-5xl mx-auto px-4 py-12">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
            <div>
                <h1 class="text-3xl font-black text-gray-900">Pesanan Saya</h1>
                <p class="text-gray-500">Pantau status kerajinan tangan pesananmu di sini.</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm font-bold text-red-500 hover:text-red-700 transition">Keluar Akun</button>
            </form>
        </div>

        @if($orders->count() > 0)
            <div class="space-y-6">
                @foreach($orders as $order)
                    <div x-data="{ detailOpen: false }" class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                        
                        <div class="p-6 md:p-8 flex flex-col md:flex-row justify-between gap-6">
                            
                            <div class="space-y-4">
                                <div class="flex items-center gap-3">
                                    <span class="text-xs font-black text-gray-400 uppercase tracking-widest">ID Pesanan #{{ $order->id }}</span>
                                    
                                    @php
                                        $statusClasses = [
                                            'menunggu pembayaran' => 'bg-gray-100 text-gray-800 border-gray-200',
                                            'pending'             => 'bg-gray-100 text-gray-800 border-gray-200',
                                            'dibayar'             => 'bg-blue-100 text-blue-800 border-blue-200',
                                            'dikemas'             => 'bg-purple-100 text-purple-800 border-purple-200',
                                            'diproses'            => 'bg-amber-100 text-amber-800 border-amber-200',
                                            'dalam_pengiriman'    => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                                            'siap_diambil'        => 'bg-sky-100 text-sky-800 border-sky-300 shadow-sm animate-pulse',
                                            'pesanan selesai'     => 'bg-green-100 text-green-800 border-green-200',
                                            'selesai'             => 'bg-green-100 text-green-800 border-green-200',
                                            'dibatalkan'          => 'bg-red-100 text-red-800 border-red-200',
                                        ];
                                        
                                        $currentStatus = strtolower($order->status);
                                        $class = $statusClasses[$currentStatus] ?? 'bg-gray-100 text-gray-800 border-gray-200';
                                        $displayStatus = str_replace('_', ' ', $order->status);
                                    @endphp
                                    
                                    <span class="px-3 py-1 text-[10px] font-bold rounded-full border {{ $class }} uppercase tracking-wider">
                                        {{ $displayStatus }}
                                    </span>
                                </div>

                                <div>
                                    <h3 class="font-bold text-lg text-gray-900">Total Tagihan: Rp {{ number_format($order->total_price, 0, ',', '.') }}</h3>
                                    <p class="text-sm text-gray-500 mt-1">Dipesan pada {{ $order->created_at->format('d M Y, H:i') }}</p>
                                </div>
                            </div>

                            <div class="flex items-center">
                                @if(in_array($currentStatus, ['menunggu pembayaran', 'pending']))
                                    <a href="{{ route('payment.show', $order->id) }}" class="w-full md:w-auto bg-amber-900 text-white px-8 py-3 rounded-2xl font-bold text-center hover:bg-amber-800 transition shadow-lg shadow-amber-900/20">
                                        Selesaikan Pembayaran
                                    </a>
                                @elseif(in_array($currentStatus, ['pesanan selesai', 'selesai']))
                                    <a href="{{ route('reviews.create', $order->id) }}" class="w-full md:w-auto bg-green-600 text-white px-8 py-3 rounded-2xl font-bold text-center hover:bg-green-700 transition shadow-lg shadow-green-600/20">
                                        Beri Ulasan Produk
                                    </a>
                                @elseif($currentStatus === 'siap_diambil')
                                    <div class="flex flex-col items-start md:items-end text-left md:text-right">
                                        <span class="text-xs text-gray-400 mb-1">Metode: Ambil Sendiri</span>
                                        <span class="text-sky-700 font-bold text-sm">Pesananmu sudah siap! Yuk ambil ke toko 🎁</span>
                                    </div>
                                @elseif($currentStatus === 'dalam_pengiriman')
                                    <div class="flex flex-col items-start md:items-end text-left md:text-right">
                                        <span class="text-xs text-gray-400 mb-1">Metode: Kurir / Ekspedisi</span>
                                        <span class="text-indigo-700 font-bold text-sm">Pesananmu sedang dalam perjalanan 🚚</span>
                                    </div>
                                @else
                                    <div class="flex flex-col items-start md:items-end text-left md:text-right">
                                        <span class="text-xs text-gray-400 mb-1">Metode: {{ $order->payment_method ?? 'Transfer' }}</span>
                                        <span class="text-amber-700 font-bold text-sm hover:underline cursor-default">Pesanan Sedang Diproses</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="px-6 md:px-8 pb-4">
                            <button @click="detailOpen = !detailOpen" class="w-full py-2.5 bg-gray-50 hover:bg-amber-50 text-gray-600 hover:text-amber-800 rounded-xl text-sm font-bold transition-colors flex items-center justify-center gap-2 border border-gray-100 hover:border-amber-200">
                                <span x-text="detailOpen ? 'Tutup Rincian Produk' : 'Lihat Produk yang Dibeli'"></span>
                                <svg class="w-4 h-4 transition-transform duration-300" :class="detailOpen ? 'rotate-180 text-amber-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                        </div>

                        <div x-show="detailOpen" x-collapse x-transition.duration.300ms class="bg-white border-t border-gray-100">
                            <div class="px-6 md:px-8 py-6">
                                <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-4">Daftar Barang</h4>
                                
                                <div class="space-y-4">
                                    @foreach($order->items as $item)
                                        <div class="flex items-center justify-between border-b border-gray-50 pb-4 last:border-0 last:pb-0">
                                            <div class="flex items-center gap-4">
                                                
                                                @if($item->product && $item->product->image)
                                                    <img src="{{ Storage::url($item->product->image) }}" class="w-12 h-12 rounded-lg object-cover border border-gray-100 shadow-sm">
                                                @else
                                                    <div class="w-12 h-12 rounded-lg bg-gray-50 flex items-center justify-center text-gray-300 border border-gray-100">
                                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                    </div>
                                                @endif
                                                
                                                <div>
                                                    <p class="font-bold text-gray-900 text-sm">{{ $item->product_name }}</p>
                                                    <p class="text-xs text-gray-500 mt-0.5">
                                                        Varian: <span class="font-semibold text-gray-700">{{ $item->variant_name ?? 'Standar' }}</span> 
                                                        • Qty: <span class="font-semibold text-amber-700">{{ $item->quantity }} pcs</span>
                                                    </p>
                                                </div>
                                            </div>
                                            
                                            <div class="text-right">
                                                <p class="font-bold text-amber-900 text-sm">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                @if($order->shipping_cost > 0)
                                    <div class="mt-4 pt-4 border-t border-dashed border-gray-200 flex justify-between items-center text-sm">
                                        <span class="font-bold text-gray-500">Ongkos Kirim / Pengantaran</span>
                                        <span class="font-bold text-gray-900">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="bg-gray-50 px-8 py-4 border-t border-gray-50 flex items-center gap-4">
                             <div class="flex-grow bg-gray-200 h-1.5 rounded-full overflow-hidden">
                                 @php
                                    $progress = [
                                        'menunggu pembayaran' => 10, 'pending' => 10, 'dibayar' => 30,
                                        'dikemas' => 50, 'diproses' => 50, 'dalam_pengiriman' => 80,
                                        'siap_diambil' => 90, 'pesanan selesai' => 100, 'selesai' => 100, 'dibatalkan' => 0,
                                    ];
                                    $w = $progress[$currentStatus] ?? 10;
                                 @endphp
                                 <div class="bg-amber-600 h-full transition-all duration-1000" style="width: {{ $w }}%"></div>
                             </div>
                             <span class="text-[10px] font-bold text-gray-400 uppercase">{{ $w }}% Selesai</span>
                        </div>
                        
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-24 bg-white rounded-3xl border-2 border-dashed border-gray-100">
                <p class="text-gray-400 font-medium mb-6">Kamu belum pernah melakukan pemesanan.</p>
                <a href="/" class="bg-amber-900 text-white px-8 py-4 rounded-2xl font-bold hover:bg-amber-800 transition shadow-xl shadow-amber-900/20">Mulai Belanja</a>
            </div>
        @endif
    </main>

</body>
</html>