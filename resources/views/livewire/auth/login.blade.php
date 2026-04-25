<x-layouts::auth :title="__('Masuk ke Wulita')">
    
    <style>
        /* Memaksa Label Tampil Tegas di Atas Input */
        label { 
            color: #451a03 !important; /* Cokelat tua pekat */
            font-weight: 800 !important; 
            font-size: 0.95rem !important;
            display: block !important;
            opacity: 1 !important;
        }
        
        /* Gaya Kotak Input */
        input:not([type="checkbox"]) { 
            background-color: #ffffff !important; 
            color: #451a03 !important; 
            border: 2px solid #e2e8f0 !important; 
            border-radius: 0.75rem !important; 
            padding: 0.75rem 1rem !important; 
            width: 100% !important;
            font-size: 1rem !important;
            transition: all 0.2s ease-in-out !important;
        }

        /* Checkbox Khusus */
        input[type="checkbox"] {
            width: 1.25rem !important;
            height: 1.25rem !important;
            border: 2px solid #cbd5e1 !important;
            border-radius: 0.25rem !important;
            color: #0ea5e9 !important; /* Biru laut */
            cursor: pointer;
        }

        /* Teks Petunjuk (Placeholder) */
        input::placeholder { 
            color: #94a3b8 !important; 
        }

        /* Warna Border Saat Diketik */
        input:not([type="checkbox"]):focus {
            border-color: #0ea5e9 !important; 
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.2) !important;
            outline: none !important;
        }
    </style>

    <div class="fixed inset-0 bg-[#F3E5DC] z-[-1] overflow-hidden flex items-center justify-center">
        <svg class="absolute top-10 left-10 w-36 h-36 text-orange-300/50 rotate-12 drop-shadow-sm" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 1.5l3.09 6.6 7.11 1.04-5.14 5.23 1.21 7.13L12 18.05l-6.27 3.45 1.21-7.13-5.14-5.23 7.11-1.04L12 1.5z" stroke-linejoin="round" stroke-linecap="round"/>
        </svg>

        <svg class="absolute -bottom-10 -right-10 w-80 h-80 text-sky-200/60 -rotate-12 drop-shadow-sm" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path fill="currentColor" d="M42.7,-73.4C55.9,-66.1,67.6,-54.9,76.5,-41.7C85.4,-28.5,91.4,-14.2,90.2,-0.7C89,12.8,80.5,25.6,71.2,36.9C61.9,48.2,51.8,58.1,39.6,65.8C27.4,73.5,13.7,79,0.3,78.5C-13.1,78,-26.2,71.5,-37.9,63.4C-49.6,55.3,-59.9,45.5,-67.2,33.9C-74.5,22.3,-78.8,8.8,-76.7,-3.9C-74.5,-16.6,-66,-28.5,-57.1,-39.1C-48.2,-49.7,-38.9,-59,-27.6,-65.7C-16.3,-72.4,-8.1,-76.5,3.3,-82C14.7,-87.5,29.5,-80.7,42.7,-73.4Z" transform="translate(100 100)" />
        </svg>
    </div>

    <div class="relative z-10 w-full max-w-lg mx-auto bg-white/95 backdrop-blur-md p-8 md:p-12 rounded-[2.5rem] shadow-2xl border border-white my-8">
        
        <div class="text-center space-y-4 mb-10">
            <div class="flex justify-center">
                <div class="bg-[#F3E5DC] p-4 rounded-full shadow-inner border-[4px] border-white">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Wulita" class="h-14 w-14 object-contain">
                </div>
            </div>
            
            <div>
                <h1 class="text-3xl font-black text-amber-950 tracking-tight">Selamat Datang Kembali</h1>
                <p class="text-base text-amber-900/70 mt-2 font-medium">Lanjutkan petualangan belanja Anda bersama Wulita.</p>
            </div>
        </div>

        <x-auth-session-status class="mb-6 text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <div class="w-full">
                <label for="email" class="mb-1.5">Alamat Email Aktif</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="email@contoh.com" />
            </div>

            <div class="w-full">
                <div class="flex justify-between items-end mb-1.5">
                    <label for="password" style="margin-bottom: 0 !important;">Kata Sandi</label>
                    
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" wire:navigate class="text-sm font-bold text-sky-600 hover:text-sky-800 transition-colors">
                            Lupa kata sandi?
                        </a>
                    @endif
                </div>
                <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi Anda" />
            </div>

            <div class="flex items-center gap-3 mt-2">
                <input id="remember" type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} />
                <label for="remember" style="margin-bottom: 0 !important; font-weight: 600 !important; cursor: pointer;">
                    Ingat saya di perangkat ini
                </label>
            </div>

            <div class="mt-4">
                <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white py-4 rounded-xl font-black text-base tracking-widest uppercase transition-all shadow-xl shadow-sky-600/30 hover:-translate-y-0.5 active:translate-y-0">
                    Masuk Sekarang
                </button>
            </div>
        </form>

        @if (Route::has('register'))
            <div class="text-center mt-8 pt-6 border-t border-gray-100">
                <p class="text-sm text-gray-500 font-medium">
                    Belum punya akun Wulita?
                    <a href="{{ route('register') }}" wire:navigate class="text-sky-600 font-bold hover:text-sky-800 ml-1 underline decoration-2 underline-offset-4">
                        Daftar Di Sini
                    </a>
                </p>
            </div>
        @endif
    </div>

</x-layouts::auth>