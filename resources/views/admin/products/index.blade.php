<x-admin-layout>
    <x-slot name="title">Daftar Produk</x-slot>
    <x-slot name="header">Katalog Produk Wulita</x-slot>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-r-lg text-green-700 font-medium shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-6">
        
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
            <form action="{{ route('admin.products.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Cari Produk</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama produk..." 
                               class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500 outline-none text-sm font-medium transition-all">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Kategori</label>
                    <select name="category" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-700 font-medium focus:ring-2 focus:ring-amber-500 outline-none text-sm transition-all cursor-pointer">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Status Stok</label>
                    <select name="stock_status" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-700 font-medium focus:ring-2 focus:ring-amber-500 outline-none text-sm transition-all cursor-pointer">
                        <option value="">Semua Status</option>
                        <option value="tersedia" {{ request('stock_status') == 'tersedia' ? 'selected' : '' }}>Stok Tersedia</option>
                        <option value="habis" {{ request('stock_status') == 'habis' ? 'selected' : '' }}>Habis (Stok 0)</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-amber-900 text-white py-2.5 rounded-xl font-bold hover:bg-amber-800 transition-all shadow-md shadow-amber-900/10">
                        Filter
                    </button>
                    @if(request()->anyFilled(['search', 'category', 'stock_status']))
                        <a href="{{ route('admin.products.index') }}" class="bg-gray-100 text-gray-500 px-4 py-2.5 rounded-xl font-bold hover:bg-gray-200 hover:text-gray-700 transition-all flex items-center justify-center" title="Reset Filter">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-gray-800 text-lg">Semua Produk ({{ $products->total() }})</h3>
                <a href="{{ route('admin.products.create') }}" class="bg-amber-900 hover:bg-amber-800 text-white px-5 py-2.5 rounded-xl font-semibold shadow-md transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Produk
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white border-b border-gray-100">
                            <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-wider">Info Produk</th>
                            <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-wider">Kategori</th>
                            <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-wider">Harga & Stok</th>
                            <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($products as $product)
                            <tr class="hover:bg-amber-50/30 transition-colors group">
                                
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-16 h-16 rounded-xl bg-gray-100 border border-gray-200 overflow-hidden flex-shrink-0 relative">
                                            @if($product->image)
                                                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-gray-300">
                                                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                </div>
                                            @endif
                                            
                                            @if($product->is_promo)
                                                <span class="absolute top-0 right-0 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-bl-lg">PROMO</span>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900 text-base">{{ $product->name }}</p>
                                            <p class="text-xs text-gray-500 mt-1 line-clamp-1">{{ $product->description }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-6">
                                    <span class="bg-amber-50 text-amber-700 text-xs font-bold px-3 py-1 rounded-full border border-amber-100">
                                        {{ $product->category->name ?? 'Tanpa Kategori' }}
                                    </span>
                                </td>

                                <td class="py-4 px-6">
                                    @if($product->is_promo)
                                        <p class="text-xs text-gray-400 line-through decoration-red-500 font-semibold mb-0.5">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                        <p class="font-black text-red-600">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</p>
                                    @else
                                        <p class="font-bold text-amber-900">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    @endif
                                    
                                    <p class="text-xs {{ $product->stock <= 0 ? 'text-red-500 font-bold' : 'text-gray-500' }} mt-1">
                                        Stok: <span class="font-bold {{ $product->stock <= 0 ? 'text-red-600' : 'text-gray-700' }}">{{ $product->stock }}</span>
                                    </p>
                                </td>

                                <td class="py-4 px-6 text-right">
                                    <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('admin.products.edit', $product->id) }}"
                                             class="p-2 text-blue-600 bg-blue-50 hover:bg-blue-100 border border-transparent hover:border-blue-200 rounded-lg transition-colors" title="Edit Produk">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        
                                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini secara permanen?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-red-600 bg-red-50 hover:bg-red-100 border border-transparent hover:border-red-200 rounded-lg transition-colors" title="Hapus Produk">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-16 text-center">
                                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4">
                                        <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    </div>
                                    <h3 class="text-lg font-bold text-gray-900 mb-1">Tidak ada produk ditemukan</h3>
                                    <p class="text-gray-500 text-sm">Coba ubah kata kunci atau hapus filter yang sedang aktif.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($products->hasPages())
                <div class="px-6 py-4 bg-gray-50/50 border-t border-gray-100">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>