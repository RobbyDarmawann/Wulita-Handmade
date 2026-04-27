<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Membership - Wulita Handmade</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-[#FAFAFA] text-gray-800 antialiased">
    
    <x-navbar />

    <main class="max-w-4xl mx-auto px-4 py-12">
        
        <div class="mb-8 flex items-center gap-4">
            <a href="{{ route('profile.edit') }}" class="w-10 h-10 bg-white border border-gray-200 rounded-full flex items-center justify-center text-gray-500 hover:bg-gray-50 hover:text-gray-900 transition-colors shadow-sm">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-black text-gray-900">Wulita Club Member</h1>
                <p class="text-sm text-gray-500 mt-0.5">Pantau progres dan nikmati keuntungan eksklusifmu.</p>
            </div>
        </div>

        @php
            $tier = $user->membership_tier ?? 'bronze';
            
            // Setelan Dinamis Berdasarkan Level
            if ($tier === 'bronze') {
                $nextTier = 'Silver';
                $neededOrders = 11 - $completedOrders;
                $target = 11;
                $progress = ($completedOrders / 11) * 100;
                $gradient = 'bg-gradient-to-br from-amber-600 to-amber-800'; 
                $badgeName = 'Bronze Member';
                $icon = '🥉';
            } elseif ($tier === 'silver') {
                $nextTier = 'Gold';
                $neededOrders = 31 - $completedOrders;
                $target = 31;
                $progress = (($completedOrders - 10) / 21) * 100;
                $gradient = 'bg-gradient-to-br from-gray-400 to-gray-600'; 
                $badgeName = 'Silver Member';
                $icon = '🥈';
            } else {
                $nextTier = 'Maksimal';
                $neededOrders = 0;
                $target = $completedOrders;
                $progress = 100;
                $gradient = 'bg-gradient-to-br from-yellow-400 to-yellow-600'; 
                $badgeName = 'Gold Member';
                $icon = '👑';
            }
        @endphp

        <div class="mb-10 p-8 md:p-10 rounded-[2.5rem] {{ $gradient }} text-white relative overflow-hidden shadow-2xl shadow-gray-200/50">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl -mr-10 -mt-10"></div>
            <div class="absolute bottom-0 left-0 w-40 h-40 bg-black opacity-10 rounded-full blur-2xl -ml-10 -mb-10"></div>

            <div class="relative z-10 flex flex-col md:flex-row items-center gap-8 md:gap-12">
                <div class="w-24 h-24 md:w-32 md:h-32 bg-white/20 backdrop-blur-md rounded-full border-4 border-white/30 flex items-center justify-center text-5xl md:text-6xl shadow-inner flex-shrink-0">
                    {{ $icon }}
                </div>
                <div class="text-center md:text-left w-full flex-grow">
                    <p class="text-xs font-black opacity-80 mb-2 uppercase tracking-[0.2em] drop-shadow-sm">Status Kamu Saat Ini</p>
                    <h2 class="text-4xl md:text-5xl font-black mb-4 drop-shadow-md">{{ $badgeName }}</h2>
                    
                    <div class="bg-black/20 backdrop-blur-md p-5 rounded-2xl border border-white/20 shadow-inner w-full">
                        @if($tier === 'gold')
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-sm font-bold drop-shadow-sm text-yellow-100">Level Tertinggi Dicapai!</span>
                                <span class="text-sm font-black drop-shadow-sm text-white">100%</span>
                            </div>
                            <div class="w-full bg-black/40 rounded-full h-3 mb-4 overflow-hidden border border-white/10">
                                <div class="bg-yellow-300 h-full rounded-full shadow-[0_0_10px_rgba(253,224,71,0.8)]" style="width: 100%"></div>
                            </div>
                            <p class="text-xs font-medium opacity-90 leading-relaxed text-yellow-50">Kamu sudah menikmati semua benefit maksimal dari Wulita Handmade. Terima kasih, Sultan!</p>
                        @else
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-sm font-bold drop-shadow-sm text-white">Progres menuju {{ $nextTier }}</span>
                                <span class="text-xs font-black drop-shadow-sm bg-white text-gray-900 px-3 py-1 rounded-lg">{{ $completedOrders }} / {{ $target }} Pesanan</span>
                            </div>
                            <div class="w-full bg-black/40 rounded-full h-3 mb-4 overflow-hidden border border-white/10">
                                <div class="bg-white h-full rounded-full transition-all duration-1000 ease-out shadow-[0_0_10px_rgba(255,255,255,0.5)]" style="width: {{ $progress }}%"></div>
                            </div>
                            <p class="text-xs font-medium opacity-90 leading-relaxed text-white">Ayo belanja <strong class="font-black text-white bg-black/30 px-1.5 py-0.5 rounded">{{ $neededOrders }} pesanan</strong> lagi untuk naik level dan membuka potongan harga permanen!</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <h3 class="text-xl font-black text-gray-900 mb-6 flex items-center gap-2">
            <svg class="w-6 h-6 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            Keuntungan Level Membership
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <div class="bg-white p-6 rounded-3xl border {{ $tier == 'bronze' ? 'border-amber-600 shadow-lg ring-4 ring-amber-50' : 'border-gray-200 opacity-60' }} relative flex flex-col transition-all">
                @if($tier == 'bronze') <div class="absolute -top-3 left-1/2 transform -translate-x-1/2 bg-amber-600 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest shadow-md">Level Kamu</div> @endif
                
                <div class="flex items-center gap-3 mb-4 mt-2">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-600 to-amber-800 text-white flex items-center justify-center text-xl shadow-md">🥉</div>
                    <div>
                        <h4 class="font-black text-gray-900 text-lg">Bronze</h4>
                        <p class="text-xs font-bold text-gray-500">0 - 10 Pesanan</p>
                    </div>
                </div>
                <div class="space-y-3 mb-6 flex-grow">
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-green-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        <p class="text-sm text-gray-600">Akses katalog produk terbaru</p>
                    </div>
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-green-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        <p class="text-sm text-gray-600">Akses Chatbot Wulita Care</p>
                    </div>
                    <div class="flex items-start gap-2 opacity-40">
                        <svg class="w-4 h-4 text-gray-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                        <p class="text-sm text-gray-600 line-through">Diskon Otomatis</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border {{ $tier == 'silver' ? 'border-gray-500 shadow-lg ring-4 ring-gray-100' : 'border-gray-200 opacity-60' }} relative flex flex-col transition-all">
                @if($tier == 'silver') <div class="absolute -top-3 left-1/2 transform -translate-x-1/2 bg-gray-500 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest shadow-md">Level Kamu</div> @endif
                
                <div class="flex items-center gap-3 mb-4 mt-2">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-gray-400 to-gray-600 text-white flex items-center justify-center text-xl shadow-md">🥈</div>
                    <div>
                        <h4 class="font-black text-gray-900 text-lg">Silver</h4>
                        <p class="text-xs font-bold text-gray-500">11 - 30 Pesanan</p>
                    </div>
                </div>
                <div class="space-y-3 mb-6 flex-grow">
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-green-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        <p class="text-sm text-gray-600 font-bold">Diskon Checkout 3% Tanpa Batas</p>
                    </div>
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-green-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        <p class="text-sm text-gray-600">Semua benefit dari level Bronze</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border {{ $tier == 'gold' ? 'border-yellow-500 shadow-lg ring-4 ring-yellow-50' : 'border-gray-200 opacity-60' }} relative flex flex-col transition-all">
                @if($tier == 'gold') <div class="absolute -top-3 left-1/2 transform -translate-x-1/2 bg-yellow-500 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest shadow-md">Level Kamu</div> @endif
                
                <div class="flex items-center gap-3 mb-4 mt-2">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-yellow-400 to-yellow-600 text-white flex items-center justify-center text-xl shadow-md">👑</div>
                    <div>
                        <h4 class="font-black text-gray-900 text-lg">Gold (Sultan)</h4>
                        <p class="text-xs font-bold text-gray-500">> 30 Pesanan</p>
                    </div>
                </div>
                <div class="space-y-3 mb-6 flex-grow">
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-green-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        <p class="text-sm text-gray-600 font-bold text-yellow-600">Diskon Checkout 5% Tanpa Batas</p>
                    </div>
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-green-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        <p class="text-sm text-gray-600">Terdaftar di laporan "VIP Sultan" Admin</p>
                    </div>
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-green-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        <p class="text-sm text-gray-600">Semua benefit dari level Silver</p>
                    </div>
                </div>
            </div>

        </div>
    </main>
</body>
</html>