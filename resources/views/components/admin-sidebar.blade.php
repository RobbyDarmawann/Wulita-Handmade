<aside class="w-64 bg-amber-950 text-amber-50 flex flex-col h-screen sticky top-0 shadow-xl z-50">
    <div class="h-20 flex items-center justify-center border-b border-amber-800/50">
        <h1 class="text-2xl font-extrabold tracking-wider text-white">
            WULITA <span class="text-amber-500 text-sm align-top">ADMIN</span>
        </h1>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto custom-scrollbar">
        
        <p class="px-2 text-xs font-semibold text-amber-500/70 uppercase tracking-wider mb-2 mt-4">Menu Utama</p>
        
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-amber-800 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-amber-800 text-white font-semibold' : 'text-amber-100' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Dashboard
        </a>

        <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-amber-800 transition-colors {{ request()->routeIs('admin.orders.*') ? 'bg-amber-800 text-white font-semibold' : 'text-amber-100' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            Daftar Pesanan
            @php
                // Menghitung pesanan yang perlu diproses (menunggu pembayaran / dibayar)
                $pendingOrders = \App\Models\Order::whereIn('status', ['menunggu pembayaran', 'dibayar'])->count();
            @endphp
            @if($pendingOrders > 0)
                <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $pendingOrders }}</span>
            @endif
        </a>

        <p class="px-2 text-xs font-semibold text-amber-500/70 uppercase tracking-wider mb-2 mt-6">Katalog</p>

        <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-amber-800 transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-amber-800 text-white font-semibold' : 'text-amber-100' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            Daftar Produk
        </a>

        <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-amber-800 transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-amber-800 text-white font-semibold' : 'text-amber-100' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            Kategori
        </a>

        <p class="px-2 text-xs font-semibold text-amber-500/70 uppercase tracking-wider mb-2 mt-6">CRM & Laporan</p>

        <a href="{{ route('admin.chat.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-amber-800 transition-colors {{ request()->routeIs('admin.chat.*') ? 'bg-amber-800 text-white font-semibold' : 'text-amber-100' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            Pesan Masuk
        </a>

        <a href="{{ route('admin.reviews.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-amber-800 transition-colors {{ request()->routeIs('admin.reviews.*') ? 'bg-amber-800 text-white font-semibold' : 'text-amber-100' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
            Ulasan Pembeli
            @php
                // Menghitung ulasan yang belum dibalas oleh admin
                $unrepliedReviews = \App\Models\Review::whereNull('admin_reply')->orWhere('admin_reply', '')->count();
            @endphp
            @if($unrepliedReviews > 0)
                <span class="ml-auto bg-amber-500 text-white text-xs font-bold px-2 py-0.5 rounded-full shadow-sm">{{ $unrepliedReviews }}</span>
            @endif
        </a>

        <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-amber-800 transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-amber-800 text-white font-semibold' : 'text-amber-100' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            Laporan Penjualan
        </a>
    </nav>

    <div class="p-4 border-t border-amber-800/50 bg-amber-900/50">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-full bg-amber-700 flex items-center justify-center font-bold text-white shadow-inner uppercase">
                {{ substr(Auth::user()->name, 0, 2) }}
            </div>
            <div>
                <p class="text-sm font-bold text-white leading-tight">{{ Auth::user()->name }}</p>
                <p class="text-[10px] text-amber-400 font-medium">Administrator</p>
            </div>
        </div>
        
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 bg-red-600/80 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Keluar
            </button>
        </form>
    </div>
</aside>