<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - Wulita Handmade</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAFAFA] text-gray-800 antialiased min-h-screen flex flex-col">
    
    <x-navbar />

    <main class="flex-grow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
                <div>
                    <h1 class="text-3xl font-black text-gray-900 tracking-tight">
                        @if($activeCategory)
                            Kategori: <span class="text-amber-600">{{ $activeCategory->name }}</span>
                        @else
                            Semua <span class="text-amber-600">Produk</span>
                        @endif
                    </h1>
                    <p class="text-gray-500 mt-1">Menampilkan produk kerajinan tangan terbaik kami.</p>
                </div>

                <form action="{{ route('katalog.index') }}" method="GET" class="relative group">
                    <input type="text" name="cari" placeholder="Cari produk..." value="{{ request('cari') }}"
                           class="w-full md:w-80 pl-12 pr-4 py-3 bg-white border border-gray-200 rounded-2xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-all shadow-sm">
                    <svg class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2 group-focus-within:text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </form>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                        <h3 class="font-black text-gray-900 mb-4 border-b pb-4">Kategori</h3>
                        <div class="space-y-2">
                            <a href="{{ route('katalog.index') }}" 
                               class="flex items-center justify-between px-3 py-2 rounded-xl text-sm {{ !request('kategori_id') ? 'bg-amber-900 text-white font-bold' : 'text-gray-600 hover:bg-amber-50 hover:text-amber-900' }} transition-all">
                                <span>Semua Produk</span>
                            </a>
                            @foreach($categories as $cat)
                                <a href="{{ route('katalog.index', ['kategori_id' => $cat->id]) }}" 
                                   class="flex items-center justify-between px-3 py-2 rounded-xl text-sm {{ request('kategori_id') == $cat->id ? 'bg-amber-900 text-white font-bold' : 'text-gray-600 hover:bg-amber-50 hover:text-amber-900' }} transition-all">
                                    <span>{{ $cat->name }}</span>
                                    <span class="text-[10px] bg-gray-100 text-gray-400 px-2 py-0.5 rounded-lg group-hover:bg-amber-200">{{ $cat->products_count }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-3">
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                        @forelse($products as $product)
                            <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl transition-all group">
                                <a href="{{ route('product.show', $product->slug) }}">
                                    <div class="aspect-square overflow-hidden bg-gray-100">
                                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" 
                                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    </div>
                                    <div class="p-5">
                                        <h3 class="font-bold text-gray-900 line-clamp-1 group-hover:text-amber-700 transition-colors">{{ $product->name }}</h3>
                                        <p class="text-amber-900 font-black mt-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    </div>
                                </a>
                            </div>
                        @empty
                            <div class="col-span-full py-20 text-center">
                                <img src="https://illustrations.popsy.co/amber/empty-state.svg" class="w-48 mx-auto mb-4 opacity-50">
                                <p class="text-gray-400 italic font-medium">Maaf, produk tidak ditemukan.</p>
                                <a href="{{ route('katalog.index') }}" class="text-amber-700 font-bold underline mt-2 inline-block">Reset Filter</a>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-12">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-100 py-8 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm text-gray-400">
            &copy; 2026 Wulita Handmade.
        </div>
    </footer>
</body>
</html>