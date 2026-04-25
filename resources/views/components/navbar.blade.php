<nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Wulita" class="h-12 w-12 object-contain rounded-full shadow-sm">
                <a href="{{ route('home') }}" class="font-extrabold text-2xl tracking-tight text-amber-900">
                    Wulita <span class="text-amber-600 font-medium">Handmade</span>
                </a>
            </div>

            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('katalog.index') }}" class="text-gray-600 hover:text-amber-700 font-medium transition {{ request()->routeIs('katalog.index') ? 'text-amber-700 font-bold' : '' }}">Katalog</a>
                <a href="{{ route('kategori.index') }}" class="text-gray-600 hover:text-amber-700 font-medium transition {{ request()->routeIs('kategori.index') ? 'text-amber-700 font-bold' : '' }}">Kategori</a>
                <a href="{{ route('about') }}" class="text-gray-600 hover:text-amber-700 font-medium transition">Tentang Kami</a>
                
                @auth
                    @if(Auth::user()->role !== 'admin')
                        <a href="{{ route('pesanan.saya') }}" class="text-amber-700 font-bold hover:text-amber-900 transition {{ request()->routeIs('pesanan.saya') ? 'underline decoration-2 underline-offset-8' : '' }}">Pesanan Saya</a>
                    @endif
                @endauth
                
                <div class="pl-4 border-l border-gray-200 flex items-center space-x-4">
                    @auth
                        <a href="{{ route('chat.index') }}" class="relative p-2 text-gray-600 hover:text-amber-700 transition-colors" title="Pesan">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                            </svg>
                            
                            @php
                                $unreadChat = \App\Models\Message::where('user_id', auth()->id())
                                                ->where('is_from_admin', true)
                                                ->where('is_read', false)
                                                ->count();
                            @endphp
                            @if($unreadChat > 0)
                                <span class="absolute top-0 right-0 bg-red-500 text-white text-[10px] font-bold h-5 w-5 flex items-center justify-center rounded-full border border-white transform translate-x-1 -translate-y-1 shadow-sm">
                                    {{ $unreadChat }}
                                </span>
                            @endif
                        </a>

                        <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-600 hover:text-amber-700 transition-colors" title="Keranjang">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            
                            @php
                                $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity');
                            @endphp
                            @if($cartCount > 0)
                                <span class="absolute top-0 right-0 bg-red-500 text-white text-[10px] font-bold h-5 w-5 flex items-center justify-center rounded-full border border-white transform translate-x-1 -translate-y-1 shadow-sm">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>

                        <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('profile.index') }}" class="text-amber-700 font-bold hover:text-amber-800 transition ml-2">
                            Halo, {{ explode(' ', Auth::user()->name)[0] }} 
                            @if(Auth::user()->role === 'admin') 
                                <span class="text-[10px] bg-amber-100 px-2 py-0.5 rounded-md ml-1 uppercase">Admin</span>
                            @endif
                        </a>
                    @else
                        <a href="/login" class="text-gray-600 hover:text-amber-700 font-medium transition">Masuk</a>
                        <a href="/register" class="bg-amber-700 hover:bg-amber-800 text-white px-5 py-2.5 rounded-full font-medium transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</nav>