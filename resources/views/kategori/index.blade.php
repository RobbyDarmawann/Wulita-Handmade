<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Produk - Wulita Handmade</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAFAFA] text-gray-800 antialiased min-h-screen flex flex-col">
    
    <x-navbar />

    <main class="flex-grow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h1 class="text-4xl font-black text-gray-900 mb-4 tracking-tight">Jelajahi Kategori <span class="text-amber-600">Produk</span></h1>
                <p class="text-gray-500">Temukan berbagai macam kerajinan tangan autentik Wulita yang dikelompokkan khusus untuk memudahkan pencarianmu.</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($categories as $category)
                    <a href="{{ route('katalog.index', ['kategori_id' => $category->id]) }}" 
                       class="group bg-white border border-gray-100 rounded-3xl p-6 hover:shadow-2xl hover:shadow-amber-900/5 hover:border-amber-200 transition-all duration-300 flex flex-col items-center justify-center text-center">
                        
                        <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 group-hover:shadow-lg transition-all duration-300 overflow-hidden border-4 border-transparent group-hover:border-amber-50">
                            @if($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                            @else
                                <svg class="w-10 h-10 text-gray-400 group-hover:text-amber-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                            @endif
                        </div>
                        
                        <h3 class="font-black text-lg text-gray-900 group-hover:text-amber-900 transition-colors">{{ $category->name }}</h3>
                        
                        <div class="mt-2 bg-gray-100 px-3 py-1 rounded-full group-hover:bg-amber-100 transition-colors">
                            <p class="text-[10px] text-gray-500 group-hover:text-amber-700 font-bold uppercase tracking-widest">
                                {{ $category->products_count ?? 0 }} Produk
                            </p>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full py-20 text-center">
                        <p class="text-gray-400 font-medium italic">Belum ada kategori yang ditambahkan oleh Admin.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-100 py-8 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm text-gray-400">
            &copy; 2026 Wulita Handmade. All rights reserved.
        </div>
    </footer>
</body>
</html>