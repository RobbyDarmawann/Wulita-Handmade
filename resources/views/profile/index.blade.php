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
            <p class="text-gray-500 mt-2">Kelola informasi dan keamanan akun kamu.</p>
        </div>

        <div class="bg-white p-8 rounded-[2rem] border border-gray-100 shadow-sm flex flex-col md:flex-row items-center md:items-start gap-8 mb-8 relative overflow-hidden">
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