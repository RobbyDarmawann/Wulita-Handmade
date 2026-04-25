<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Wulita Handmade</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-800 antialiased">
    
    <x-navbar />
    
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 mt-6">
            <div class="bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-2xl relative shadow-sm flex items-center justify-between" role="alert">
                <div class="flex items-center gap-3">
                    <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="block sm:inline font-bold">{{ session('success') }}</span>
                </div>
                <a href="/keranjang" class="ml-4 bg-green-600 text-white px-4 py-2 rounded-xl text-sm font-bold hover:bg-green-700 transition-colors shadow-md shadow-green-600/20">Lihat Keranjang ➔</a>
            </div>
        </div>
    @endif

    <div x-data="{ 
            activeImage: @js(Storage::url($product->image)),
            price: {{ $product->price }},
            stock: {{ $product->stock }},
            selected: '',
            hasVariants: {{ $product->variants->count() > 0 ? 'true' : 'false' }},
            qty: 1 
        }">
        
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                
                <div class="space-y-4">
                    <div class="aspect-square rounded-3xl overflow-hidden bg-gray-50 border border-gray-100 shadow-sm relative group">
                        <img :src="activeImage" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    </div>

                    <div class="flex gap-4 overflow-x-auto pb-2 scrollbar-hide">
                        <div @click="
                                activeImage = @js(Storage::url($product->image)); 
                                selected = '';
                                price = {{ $product->price }};
                                stock = {{ $product->stock }};
                                qty = 1;
                             " 
                             class="w-20 h-20 flex-shrink-0 rounded-xl overflow-hidden border-2 cursor-pointer transition-all"
                             :class="activeImage === @js(Storage::url($product->image)) ? 'border-amber-600 ring-2 ring-amber-600 ring-offset-2' : 'border-gray-100 hover:border-gray-300'">
                            <img src="{{ Storage::url($product->image) }}" class="w-full h-full object-cover">
                        </div>

                        @foreach($product->variants as $variant)
                            @if($variant->image)
                                @php 
                                    $variantPrice = $variant->price > 0 ? $variant->price : $product->price; 
                                @endphp
                                <div @click="
                                        activeImage = @js(Storage::url($variant->image)); 
                                        selected = @js($variant->name); 
                                        price = {{ $variantPrice }}; 
                                        stock = {{ $variant->stock }};
                                        qty = 1; 
                                     " 
                                     class="w-20 h-20 flex-shrink-0 rounded-xl overflow-hidden border-2 cursor-pointer transition-all"
                                     :class="activeImage === @js(Storage::url($variant->image)) ? 'border-amber-600 ring-2 ring-amber-600 ring-offset-2' : 'border-gray-100 hover:border-gray-300'">
                                    <img src="{{ Storage::url($variant->image) }}" class="w-full h-full object-cover">
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col">
                    <h1 class="text-4xl font-black text-gray-900 mb-4">{{ $product->name }}</h1>
                    
                    <div class="mb-6 flex items-center gap-4">
                        <span class="text-4xl font-bold text-amber-900" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(price)"></span>
                        
                        @if($product->reviews->count() > 0)
                        <div class="flex items-center gap-1.5 bg-gray-50 px-3 py-1.5 rounded-full border border-gray-100 cursor-pointer hover:bg-gray-100 transition-colors" onclick="document.getElementById('ulasan').scrollIntoView({behavior: 'smooth'})">
                            <svg class="w-4 h-4 text-amber-400 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span class="font-bold text-sm text-gray-700">{{ number_format($product->reviews->avg('rating'), 1) }}</span>
                            <span class="text-xs text-gray-400">({{ $product->reviews->count() }} Ulasan)</span>
                        </div>
                        @endif
                    </div>

                    <div class="bg-gray-50 p-6 rounded-2xl mb-8 border border-gray-100">
                        <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                    </div>

                    @if($product->variants->count() > 0)
                        <div class="mb-8">
                            <h3 class="text-sm font-bold text-gray-900 mb-4 tracking-wider">PILIH VARIAN: <span class="text-amber-600" x-text="selected"></span></h3>
                            <div class="flex flex-wrap gap-3">
                                @foreach($product->variants as $variant)
                                    @php 
                                        $variantPrice = $variant->price > 0 ? $variant->price : $product->price; 
                                    @endphp
                                    
                                    <button type="button" 
                                            @click="
                                                selected = @js($variant->name); 
                                                price = {{ $variantPrice }}; 
                                                stock = {{ $variant->stock }};
                                                qty = 1; 
                                                @if($variant->image) activeImage = @js(Storage::url($variant->image)); @endif
                                            "
                                            :class="selected === @js($variant->name) ? 'border-amber-900 bg-amber-50 text-amber-900 ring-2 ring-amber-900' : 'border-gray-200 text-gray-600 hover:border-amber-300'"
                                            class="px-6 py-3 rounded-2xl border-2 transition-all shadow-sm flex flex-col items-start justify-center text-left relative overflow-hidden">
                                        
                                        <span class="font-bold text-sm">{{ $variant->name }}</span>
                                        
                                        @if($variantPrice != $product->price)
                                            <span class="text-xs font-bold text-amber-600 mt-0.5">
                                                Rp {{ number_format($variantPrice, 0, ',', '.') }}
                                            </span>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="mb-8">
                        <h3 class="text-sm font-bold text-gray-900 mb-4 tracking-wider">ATUR JUMLAH:</h3>
                        <div class="flex items-center gap-6">
                            
                            <div class="flex items-center bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm">
                                <button type="button" @click="if(qty > 1) qty--" 
                                        class="w-12 h-12 flex items-center justify-center text-gray-500 hover:bg-amber-50 hover:text-amber-900 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                </button>
                                
                                <input type="text" x-bind:value="qty" readonly 
                                       class="w-12 text-center font-black text-gray-900 border-none focus:ring-0 p-0 bg-transparent">
                                
                                <button type="button" @click="if(qty < stock) qty++; else alert('Maksimal pembelian ' + stock + ' pcs untuk varian ini.')" 
                                        class="w-12 h-12 flex items-center justify-center text-gray-500 hover:bg-amber-50 hover:text-amber-900 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                </button>
                            </div>

                            <p class="text-sm text-gray-500">Sisa Stok: <strong x-text="stock" class="text-amber-600"></strong></p>
                        </div>
                    </div>

                    <div class="mt-auto">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            
                            <form action="{{ route('cart.store', $product->id) }}" method="POST" class="w-full"
                                  @submit.prevent="if(hasVariants && selected === '') { alert('Ups! Jangan lupa pilih variannya dulu ya.'); } else { $el.submit(); }">
                                @csrf
                                <input type="hidden" name="variant_name" x-bind:value="selected">
                                <input type="hidden" name="price" x-bind:value="price">
                                <input type="hidden" name="quantity" x-bind:value="qty">

                                <button type="submit" 
                                        :class="(hasVariants && selected === '') ? 'bg-gray-300 cursor-not-allowed shadow-none text-gray-500' : 'bg-amber-900 hover:bg-amber-800 active:scale-95 shadow-xl shadow-amber-900/20 text-white'"
                                        class="w-full py-5 rounded-2xl font-bold text-lg transition-all flex items-center justify-center gap-3">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    <span x-text="(hasVariants && selected === '') ? 'Pilih Varian Dulu' : 'Masukkan Keranjang'"></span>
                                </button>
                            </form>

                            <a href="{{ route('chat.index', ['product_id' => $product->id]) }}" 
                               class="border-2 border-amber-900 text-amber-900 py-5 rounded-2xl font-bold text-center hover:bg-amber-50 hover:shadow-lg transition-all flex items-center justify-center gap-3">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                Tanya Lewat Chat
                            </a>
                            
                        </div>
                    </div>
                    
                </div>
            </div>
        </main>

        <section id="ulasan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 border-t border-gray-100 pt-16 mb-20">
            <div class="flex flex-col lg:flex-row justify-between items-start gap-12">
                
                <div class="w-full lg:w-1/3 sticky top-24">
                    <h3 class="text-2xl font-black text-gray-900 mb-6">Ulasan Pembeli</h3>
                    
                    <div class="flex flex-col gap-4 bg-white p-8 rounded-3xl border border-gray-100 shadow-xl shadow-gray-100/50">
                        <div class="flex items-center gap-6">
                            <div class="text-7xl font-black text-gray-900 tracking-tighter">
                                {{ $product->reviews->count() > 0 ? number_format($product->reviews->avg('rating'), 1) : '0.0' }}<span class="text-3xl text-gray-300 font-bold">/5</span>
                            </div>
                            <div class="flex flex-col gap-1">
                                <div class="flex text-amber-400">
                                    @php $avgRating = $product->reviews->avg('rating') ?? 0; @endphp
                                    @for($i=1; $i<=5; $i++)
                                        <svg class="w-7 h-7 {{ $i <= round($avgRating) ? 'fill-current drop-shadow-sm' : 'text-gray-200' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                                <p class="text-sm font-bold text-gray-500">Dari {{ $product->reviews->count() }} Penilaian</p>
                            </div>
                        </div>
                        
                        <hr class="border-gray-100 my-2">
                        <p class="text-xs text-gray-400 font-medium leading-relaxed">Ulasan di bawah ini adalah murni dari pelanggan yang telah menerima dan mengonfirmasi pesanan mereka.</p>
                    </div>
                </div>

                <div class="w-full lg:w-2/3 space-y-6">
                    @forelse($product->reviews as $review)
                        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                            
                            <div class="flex justify-between items-start mb-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-amber-100 text-amber-900 rounded-full flex items-center justify-center font-black text-lg flex-shrink-0">
                                        {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <p class="font-bold text-gray-900">{{ $review->user->name }}</p>
                                            <span class="bg-green-100 text-green-700 text-[9px] px-2 py-0.5 rounded-full font-black uppercase tracking-wider flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                                Terverifikasi
                                            </span>
                                        </div>
                                        
                                        <div class="flex text-amber-400 mt-1.5">
                                            @for($i=1; $i<=5; $i++)
                                                <svg class="w-4 h-4 {{ $i <= $review->rating ? 'fill-current' : 'text-gray-200' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            @endfor
                                        </div>

                                        @php
                                            $orderItem = \App\Models\OrderItem::where('order_id', $review->order_id)
                                                                            ->where('product_id', $review->product_id)
                                                                            ->first();
                                        @endphp
                                        @if($orderItem && $orderItem->variant_name)
                                            <p class="text-[10px] text-gray-400 font-medium mt-1.5">
                                                Varian dibeli: <span class="font-bold text-gray-600 bg-gray-50 px-2 py-0.5 rounded-md border border-gray-100">{{ $orderItem->variant_name }}</span>
                                            </p>
                                        @endif
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                            </div>
                            
                            @if($review->comment)
                                <p class="text-gray-700 text-sm leading-relaxed mb-5">{{ $review->comment }}</p>
                            @endif
                            
                            @if($review->image)
                                <div class="mb-5">
                                    <a href="{{ Storage::url($review->image) }}" target="_blank" class="inline-block relative group">
                                        <img src="{{ Storage::url($review->image) }}" class="w-32 h-32 object-cover rounded-2xl border border-gray-200 shadow-sm transition-all duration-300 group-hover:shadow-md group-hover:scale-105">
                                        <div class="absolute inset-0 bg-black/40 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                        </div>
                                    </a>
                                </div>
                            @endif

                            @if($review->admin_reply)
                                <div class="bg-amber-50/50 p-5 rounded-2xl border border-amber-100 mt-2 flex gap-4">
                                    <div class="w-8 h-8 rounded-full bg-amber-900 text-white flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-black text-amber-900 uppercase tracking-widest mb-1.5">Balasan Wulita Handmade</p>
                                        <p class="text-sm text-gray-800 font-medium leading-relaxed">"{{ $review->admin_reply }}"</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-20 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200">
                            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm border border-gray-100">
                                <svg class="w-10 h-10 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                            </div>
                            <p class="text-gray-900 font-black text-lg mb-1">Belum Ada Ulasan</p>
                            <p class="text-sm text-gray-500">Jadilah pelanggan pertama yang memberikan ulasan untuk produk ini!</p>
                        </div>
                    @endempty
                </div>
            </div>
        </section>

        @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24 border-t border-gray-100 pt-16">
            <h2 class="text-2xl font-black text-gray-900 mb-8">Mungkin Kamu Juga Suka</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                @foreach($relatedProducts as $related)
                    <a href="{{ route('product.show', $related->slug) }}" class="group block bg-white rounded-3xl border border-gray-100 hover:border-amber-400 hover:shadow-xl transition-all overflow-hidden relative">
                        @if($related->is_promo)
                            <div class="absolute top-4 left-4 z-10 bg-red-500 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-wider">Promo</div>
                        @endif
                        
                        <div class="aspect-square bg-gray-100 overflow-hidden relative">
                            <img src="{{ Storage::url($related->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                        
                        <div class="p-5">
                            <p class="text-xs text-amber-600 font-bold uppercase tracking-wider mb-1">{{ $related->category->name ?? 'Kategori' }}</p>
                            <h3 class="font-bold text-gray-900 mb-2 truncate">{{ $related->name }}</h3>
                            <p class="font-black text-amber-900">Rp {{ number_format($related->price, 0, ',', '.') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
        @endif

    </div>

</body>
</html>