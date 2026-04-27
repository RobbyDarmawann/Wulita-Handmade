@props(['product'])

<a href="/produk/{{ $product->slug }}" class="block group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
    
    <div class="relative h-64 bg-gray-50 overflow-hidden flex items-center justify-center">
        @if($product->image)
            <img src="{{ Storage::url($product->image) }}" 
                 alt="{{ $product->name }}" 
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @else
            <svg class="w-16 h-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        @endif
        
        @if($product->is_promo)
            @php
                // Kalkulasi otomatis diskon (dalam persen)
                $discountPercent = round((($product->price - $product->discount_price) / $product->price) * 100);
            @endphp
            <div class="absolute top-3 left-3 bg-red-600 text-white text-[10px] font-black px-3 py-1.5 rounded-full shadow-lg flex items-center gap-1 animate-pulse">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.381z" clip-rule="evenodd"/></svg>
                HEMAT {{ $discountPercent }}%
            </div>
        @endif
    </div>
    
    <div class="p-5 flex flex-col h-full">
        <div class="text-xs font-bold text-amber-600 mb-2 uppercase tracking-wider">
            {{ $product->category->name ?? 'Koleksi Wulita' }}
        </div>
        <h3 class="font-bold text-gray-900 text-xl mb-1 line-clamp-1 group-hover:text-amber-700 transition-colors">{{ $product->name }}</h3>
        <p class="text-gray-500 text-sm mb-4 line-clamp-2">{{ $product->description }}</p>
        
        <div class="flex items-center justify-between mt-auto pt-2">
            <div class="flex flex-col">
                @if($product->is_promo)
                    <span class="text-[11px] text-gray-400 font-bold line-through decoration-red-500 mb-0.5">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </span>
                    <span class="text-xl font-black text-red-600 drop-shadow-sm">
                        Rp {{ number_format($product->discount_price, 0, ',', '.') }}
                    </span>
                @else
                    <span class="text-xl font-extrabold text-amber-900">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </span>
                @endif
                <span class="text-[10px] text-gray-400 font-medium mt-1">Stok Total: {{ $product->stock }}</span>
            </div>
            
            <button class="{{ $product->is_promo ? 'bg-red-50 text-red-600 hover:bg-red-600 hover:shadow-md' : 'bg-amber-100 text-amber-800 hover:bg-amber-700' }} hover:text-white p-2.5 rounded-full transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </button>
        </div>
    </div>
</a>