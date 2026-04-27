<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Saya - Wulita Handmade</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-[#FAFAFA] text-gray-800 antialiased">
    
    <x-navbar />

    <main class="max-w-3xl mx-auto px-4 py-12">
        
        <div class="mb-10">
            <h1 class="text-3xl font-black text-gray-900">Akun Saya</h1>
            <p class="text-gray-500 mt-2">Kelola informasi, keamanan, dan level membership kamu.</p>
        </div>

        <div class="bg-white p-8 rounded-[2rem] border border-gray-100 shadow-sm flex flex-col md:flex-row items-center md:items-start gap-8 mb-6 relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-amber-50 rounded-full z-0 opacity-50"></div>
            
            <div class="w-24 h-24 bg-amber-900 text-amber-100 rounded-full flex items-center justify-center text-4xl font-black shadow-inner z-10 flex-shrink-0">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            
            <div class="text-center md:text-left z-10">
                <h2 class="text-2xl font-black text-gray-900 mb-1">{{ auth()->user()->name }}</h2>
                <p class="text-gray-500 mb-3">{{ auth()->user()->email }}</p>
                <div class="inline-block bg-amber-100 text-amber-900 px-4 py-1.5 rounded-full text-xs font-bold tracking-widest uppercase shadow-sm">
                    Pelanggan Wulita
                </div>
            </div>
        </div>

        @php
            $user = auth()->user();
            $completedOrders = $user->orders()->where('status', 'pesanan selesai')->count();
            $tier = $user->membership_tier ?? 'bronze';
            $points = $user->points ?? 0;

            if ($tier === 'bronze') {
                $nextTier = 'Silver';
                $neededOrders = 11 - $completedOrders;
                $target = 11;
                $progress = ($completedOrders / 11) * 100;
                $gradient = 'bg-gradient-to-br from-amber-600 to-amber-800'; 
                $badgeName = 'Bronze Member';
                $benefit = 'Nikmati diskon eksklusif dengan menaikkan levelmu!';
            } elseif ($tier === 'silver') {
                $nextTier = 'Gold';
                $neededOrders = 31 - $completedOrders;
                $target = 31;
                $progress = (($completedOrders - 10) / 21) * 100;
                $gradient = 'bg-gradient-to-br from-gray-400 to-gray-600'; 
                $badgeName = 'Silver Member';
                $benefit = 'Diskon Otomatis 3% di setiap transaksi!';
            } else {
                $nextTier = 'Maksimal';
                $neededOrders = 0;
                $target = $completedOrders;
                $progress = 100;
                $gradient = 'bg-gradient-to-br from-yellow-400 to-yellow-600'; 
                $badgeName = 'Gold Member';
                $benefit = 'Diskon Otomatis 5% + Layanan VIP Prioritas!';
            }
        @endphp

        <div class="mb-10 p-8 rounded-[2rem] {{ $gradient }} text-white relative overflow-hidden shadow-xl shadow-gray-200 group">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl -mr-10 -mt-10 group-hover:scale-110 transition-transform duration-700"></div>
            <div class="absolute bottom-0 left-0 w-40 h-40 bg-black opacity-10 rounded-full blur-2xl -ml-10 -mb-10"></div>

            <div class="relative z-10 flex flex-col md:flex-row justify-between items-start gap-8">
                
                <div class="w-full md:w-1/2 flex flex-col h-full justify-between">
                    <div>
                        <p class="text-[10px] font-black opacity-80 mb-2 uppercase tracking-[0.2em] drop-shadow-sm flex items-center gap-1.5">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 2a1 1 0 01.832.545l2.455 4.975 5.49.798a1 1 0 01.554 1.706l-3.974 3.874.938 5.467a1 1 0 01-1.45 1.054L10 17.785l-4.912 2.583a1 1 0 01-1.45-1.054l.938-5.467-3.974-3.874a1 1 0 01.554-1.706l5.49-.798 2.455-4.975A1 1 0 0110 2z" clip-rule="evenodd"/></svg>
                            Wulita Club Card
                        </p>
                        <h2 class="text-3xl font-black mb-1 drop-shadow-sm">{{ $badgeName }}</h2>
                        <p class="text-sm font-medium opacity-90 mb-5">{{ $benefit }}</p>
                        
                        <div class="inline-flex items-center gap-2 bg-black/20 backdrop-blur-sm px-4 py-2.5 rounded-xl border border-white/10 shadow-inner">
                            <svg class="w-5 h-5 text-yellow-300 drop-shadow-md" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span class="font-bold text-sm">{{ number_format($points, 0, ',', '.') }} Poin Terkumpul</span>
                        </div>
                    </div>

                    <a href="{{ route('profile.membership') }}" class="mt-6 md:mt-8 w-fit inline-flex items-center gap-2 text-sm font-black text-white bg-white/20 hover:bg-white/30 px-6 py-3 rounded-xl backdrop-blur-md border border-white/40 transition-all hover:-translate-y-1 hover:shadow-[0_10px_20px_rgba(0,0,0,0.1)] group">
                        Lihat Detail Member
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>

                <div class="w-full md:w-1/2 bg-white/10 backdrop-blur-md p-6 rounded-[1.5rem] border border-white/20 shadow-inner">
                    @if($tier === 'gold')
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-sm font-bold drop-shadow-sm text-yellow-100">Level Tertinggi!</span>
                            <span class="text-sm font-black drop-shadow-sm bg-yellow-400 text-yellow-900 px-2 py-0.5 rounded">100%</span>
                        </div>
                        <div class="w-full bg-black/30 rounded-full h-3.5 mb-4 overflow-hidden border border-white/10 shadow-inner">
                            <div class="bg-yellow-300 h-full rounded-full shadow-[0_0_10px_rgba(253,224,71,0.8)]" style="width: 100%"></div>
                        </div>
                        <p class="text-xs font-medium opacity-90 leading-relaxed">Kamu adalah <strong>Pelanggan Sultan</strong>. Klik tombol detail untuk melihat semua fasilitas VIP kamu.</p>
                    @else
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-sm font-bold drop-shadow-sm">Menuju {{ $nextTier }}</span>
                            <span class="text-xs font-black drop-shadow-sm bg-black/30 px-2.5 py-1 rounded-md border border-white/10">{{ $completedOrders }} / {{ $target }} Pesanan</span>
                        </div>
                        <div class="w-full bg-black/30 rounded-full h-3.5 mb-4 overflow-hidden border border-white/10 shadow-inner">
                            <div class="bg-white h-full rounded-full transition-all duration-1000 ease-out shadow-[0_0_8px_rgba(255,255,255,0.5)]" style="width: {{ $progress }}%"></div>
                        </div>
                        <p class="text-xs font-medium opacity-90 leading-relaxed">Hanya butuh <strong class="font-black text-white bg-black/20 px-1.5 rounded">{{ $neededOrders }} pesanan</strong> lagi untuk naik level dan menikmati potongan harga otomatis.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-12">
            <a href="{{ route('profile.edit') }}" class="group bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm hover:border-amber-400 hover:shadow-md transition-all flex items-center justify-between">
                <div>
                    <h3 class="font-black text-gray-900 mb-1">Edit Profil</h3>
                    <p class="text-xs text-gray-500">Ubah nama & alamat email</p>
                </div>
                <div class="w-10 h-10 bg-gray-50 group-hover:bg-amber-100 text-gray-400 group-hover:text-amber-600 rounded-full flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </div>
            </a>

            <a href="{{ route('profile.password.edit') }}#password-section" class="group bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm hover:border-amber-400 hover:shadow-md transition-all flex items-center justify-between">
                <div>
                    <h3 class="font-black text-gray-900 mb-1">Keamanan Akun</h3>
                    <p class="text-xs text-gray-500">Perbarui kata sandi</p>
                </div>
                <div class="w-10 h-10 bg-gray-50 group-hover:bg-amber-100 text-gray-400 group-hover:text-amber-600 rounded-full flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
            </a>
        </div>

        <div class="bg-red-50 p-8 rounded-[2rem] border border-red-100 flex flex-col sm:flex-row justify-between items-center gap-6">
            <div>
                <h2 class="text-lg font-black text-red-900 mb-1">Keluar dari Akun</h2>
                <p class="text-sm text-red-700/80">Sesi kamu akan diakhiri dengan aman.</p>
            </div>
            
            <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                @csrf
                <button type="submit" class="w-full sm:w-auto bg-red-600 text-white px-8 py-3.5 rounded-2xl font-black text-sm hover:bg-red-700 transition-colors shadow-lg shadow-red-600/20 active:scale-[0.98] flex justify-center items-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    LOGOUT
                </button>
            </form>
        </div>

    </main>
</body>
</html>