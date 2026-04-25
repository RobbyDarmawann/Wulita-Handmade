@props(['category'])

<a href="{{ route('katalog.index', ['kategori_id' => $category->id]) }}" 
   class="group bg-white border border-gray-100 rounded-3xl p-6 hover:shadow-2xl hover:shadow-amber-900/5 hover:border-amber-200 transition-all duration-300 flex flex-col items-center justify-center text-center">
    
    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-amber-50 transition-all duration-300">
        <svg class="w-10 h-10 text-gray-400 group-hover:text-amber-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
        </svg>
    </div>
    
    <h3 class="font-black text-lg text-gray-900 group-hover:text-amber-900 transition-colors">{{ $category->name }}</h3>
    
    <div class="mt-2 bg-gray-100 px-3 py-1 rounded-full group-hover:bg-amber-100 transition-colors">
        <p class="text-[10px] text-gray-500 group-hover:text-amber-700 font-bold uppercase tracking-widest">
            {{ $category->products_count ?? 0 }} Produk
        </p>
    </div>
</a>