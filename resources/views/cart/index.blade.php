<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Wulita Handmade</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-[#FAFAFA] text-gray-800 antialiased">
    
    <x-navbar />

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-black text-gray-900 mb-8">Keranjang Belanja</h1>

        @if($cartItems->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                
                <div class="lg:col-span-2 space-y-4">
                    @foreach($cartItems as $item)
                        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex flex-col sm:flex-row items-center gap-6 relative">
                            <form action="{{ route('cart.destroy', $item->id) }}" method="POST" class="absolute top-4 right-4">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-gray-300 hover:text-red-500 transition-colors p-2" title="Hapus Barang">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>

                            <img src="{{ Storage::url($item->product->image) }}" class="w-24 h-24 object-cover rounded-2xl bg-gray-50">
                            
                            <div class="flex-grow text-center sm:text-left mt-4 sm:mt-0">
                                <h3 class="font-bold text-lg text-gray-900 leading-tight">{{ $item->product->name }}</h3>
                                <p class="text-amber-600 text-sm font-bold mt-1">Varian: {{ $item->variant_name ?? 'Standar' }}</p>
                                <p class="text-gray-900 font-black mt-2">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>

                            <div class="flex items-center gap-4 bg-gray-50 px-4 py-2 rounded-xl mt-4 sm:mt-0">
                                <span class="text-sm font-bold text-gray-500">Jumlah:</span>
                                <span class="font-black text-gray-900 text-lg">{{ $item->quantity }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm sticky top-28">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Ringkasan Pesanan</h2>
                        
                        <div class="flex justify-between mb-4 text-gray-600">
                            <span>Total Harga Barang</span>
                            <span class="font-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        
                        <hr class="border-gray-100 my-6">
                        
                        <div class="flex justify-between mb-8 text-2xl font-black text-amber-900">
                            <span>Total</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        
                        <a href="{{ route('checkout.index') }}" class="w-full bg-amber-900 text-white py-4 rounded-2xl font-bold text-lg shadow-xl shadow-amber-900/20 hover:bg-amber-800 transition-all active:scale-95 flex items-center justify-center gap-2">
                            Lanjut Pembayaran
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-32 bg-white rounded-3xl border border-dashed border-gray-200">
                <div class="w-24 h-24 bg-amber-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Keranjang Kamu Kosong</h3>
                <p class="text-gray-500 mb-8">Yuk, temukan kerajinan tangan Gorontalo favoritmu!</p>
                <a href="/#katalog" class="inline-block bg-amber-900 text-white px-8 py-4 rounded-full font-bold hover:bg-amber-800 transition-colors shadow-lg">
                    Mulai Belanja Sekarang
                </a>
            </div>
        @endif
    </main>

</body>
</html>