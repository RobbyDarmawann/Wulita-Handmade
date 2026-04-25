<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wulita Handmade - Aksesoris Gorontalo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAFAFA] text-gray-800 font-sans antialiased">

    <x-navbar />

    <x-hero />

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16" id="katalog">
        
        <div class="flex flex-col md:flex-row md:justify-between md:items-end gap-6 mb-12">
            <div>
                <h2 class="text-4xl font-black text-gray-900 tracking-tight">Koleksi Kami</h2>
                <p class="text-gray-500 mt-2 text-lg">Temukan kerajinan tangan khas Gorontalo yang sesuai dengan gayamu.</p>
            </div>

            <div class="bg-white p-3 rounded-2xl shadow-sm border border-gray-200 w-full md:w-auto">
                <form action="{{ route('home') }}#katalog" method="GET" class="flex flex-wrap items-center gap-3">
                    
                    <div class="relative flex-grow md:flex-grow-0">
                        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama barang..." 
                               class="pl-10 pr-4 py-2 w-full md:w-48 border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500 outline-none text-sm transition-all focus:md:w-64">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>

                    <select name="kategori" onchange="this.form.submit()" 
                            class="px-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-500 outline-none bg-gray-50 text-sm font-medium cursor-pointer hover:bg-gray-100 transition-colors">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}" {{ request('kategori') == $category->slug ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <label class="flex items-center gap-2 cursor-pointer bg-amber-50 px-4 py-2.5 rounded-xl border border-amber-100 hover:bg-amber-100 transition-colors select-none">
                        <input type="checkbox" name="promo" value="1" onchange="this.form.submit()" {{ request('promo') ? 'checked' : '' }} 
                               class="w-4 h-4 text-amber-600 rounded focus:ring-amber-500 cursor-pointer">
                        <span class="text-sm font-bold text-amber-900">Promo</span>
                    </label>

                    @if(request()->hasAny(['cari', 'kategori', 'promo']))
                        <a href="{{ route('home') }}#katalog" class="text-xs font-bold text-red-500 hover:text-red-700 bg-red-50 px-3 py-2.5 rounded-xl transition-colors">
                            X Hapus Filter
                        </a>
                    @endif
                    
                    <button type="submit" class="hidden">Cari</button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse($latestProducts as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="col-span-full py-24 text-center">
                    <div class="bg-gray-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Produk Tidak Ditemukan</h3>
                    <p class="text-gray-500 mt-2">Maaf, tidak ada koleksi yang cocok dengan kriteria pencarianmu.</p>
                    <a href="{{ route('home') }}#katalog" class="mt-6 inline-block bg-amber-900 text-white px-8 py-3 rounded-xl font-bold hover:bg-amber-800 transition-all">
                        Tampilkan Semua Koleksi
                    </a>
                </div>
            @endforelse
        </div>

    </main>

    <footer class="bg-amber-950 text-amber-50 py-12 text-center">
        <p class="opacity-80">&copy; {{ date('Y') }} Wulita Handmade. Dibuat dengan ♥ di Gorontalo.</p>
    </footer>

</body>
</html>