<x-layouts::auth :title="__('Daftar Akun Wulita')">
    
    <style>
        /* Input putih bersih, teks ketikan gelap, ukuran normal */
        input, textarea, .flux-input { 
            background-color: #ffffff !important; 
            color: #451a03 !important; 
            border: 1px solid #d6d3d1 !important; /* Border abu-abu netral */
            border-radius: 0.75rem !important; 
            padding: 0.6rem 1rem !important; 
            width: 100% !important;
        }

        /* Warna teks contoh (Placeholder) */
        input::placeholder, textarea::placeholder { 
            color: #a8a29e !important; 
        }

        /* Warna border biru laut saat diketik */
        input:focus, textarea:focus {
            border-color: #0284c7 !important; 
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15) !important;
            outline: none !important;
        }
    </style>

    <div class="fixed inset-0 bg-[#F3E5DC] z-[-1] overflow-hidden flex items-center justify-center">
        <svg class="absolute top-10 left-10 w-32 h-32 text-orange-300/50 rotate-12 drop-shadow-sm" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 1.5l3.09 6.6 7.11 1.04-5.14 5.23 1.21 7.13L12 18.05l-6.27 3.45 1.21-7.13-5.14-5.23 7.11-1.04L12 1.5z" stroke-linejoin="round" stroke-linecap="round"/>
        </svg>

        <svg class="absolute -bottom-10 -right-10 w-72 h-72 text-sky-200/60 -rotate-12 drop-shadow-sm" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path fill="currentColor" d="M42.7,-73.4C55.9,-66.1,67.6,-54.9,76.5,-41.7C85.4,-28.5,91.4,-14.2,90.2,-0.7C89,12.8,80.5,25.6,71.2,36.9C61.9,48.2,51.8,58.1,39.6,65.8C27.4,73.5,13.7,79,0.3,78.5C-13.1,78,-26.2,71.5,-37.9,63.4C-49.6,55.3,-59.9,45.5,-67.2,33.9C-74.5,22.3,-78.8,8.8,-76.7,-3.9C-74.5,-16.6,-66,-28.5,-57.1,-39.1C-48.2,-49.7,-38.9,-59,-27.6,-65.7C-16.3,-72.4,-8.1,-76.5,3.3,-82C14.7,-87.5,29.5,-80.7,42.7,-73.4Z" transform="translate(100 100)" />
        </svg>
    </div>

    <div class="relative z-10 w-full max-w-lg mx-auto bg-white/95 backdrop-blur-md p-8 rounded-[2rem] shadow-xl border border-white/60 my-6">
        
        <div class="text-center space-y-4 mb-8">
            <div class="flex justify-center">
                <div class="bg-[#F3E5DC] p-3 rounded-full shadow-inner border-[3px] border-white">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Wulita" class="h-12 w-12 object-contain">
                </div>
            </div>
            
            <div>
                <h1 class="text-2xl font-black text-amber-950 tracking-tight">Menyelam Bersama Wulita</h1>
                <p class="text-sm text-amber-900/70 mt-1">Buat akunmu dan temukan harta karun pesisir.</p>
            </div>
        </div>

        <x-auth-session-status class="mb-4 text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-5">
            @csrf

            <div class="w-full">
                <label class="block text-[#451a03] font-extrabold text-sm mb-1.5">Nama Penjelajah (Lengkap)</label>
                <flux:input name="name" :value="old('name')" type="text" required autofocus placeholder="Contoh: Budi Santoso" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 w-full">
                <div class="w-full">
                    <label class="block text-[#451a03] font-extrabold text-sm mb-1.5">Alamat Email</label>
                    <flux:input name="email" :value="old('email')" type="email" required placeholder="budi@contoh.com" />
                </div>
                <div class="w-full">
                    <label class="block text-[#451a03] font-extrabold text-sm mb-1.5">Nomor WhatsApp</label>
                    <flux:input name="phone_number" :value="old('phone_number')" type="tel" required placeholder="0812xxxx" />
                </div>
            </div>

            <div class="w-full">
                <label class="block text-[#451a03] font-extrabold text-sm mb-1.5">Alamat Pengiriman</label>
                <flux:textarea name="address" required rows="2" placeholder="Nama jalan, nomor rumah, kota..." >{{ old('address') }}</flux:textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 w-full">
                <div class="w-full">
                    <label class="block text-[#451a03] font-extrabold text-sm mb-1.5">Kata Sandi</label>
                    <flux:input name="password" type="password" required viewable placeholder="Min 8 karakter" />
                </div>
                <div class="w-full">
                    <label class="block text-[#451a03] font-extrabold text-sm mb-1.5">Ulangi Sandi</label>
                    <flux:input name="password_confirmation" type="password" required viewable placeholder="Ulangi sandi" />
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white py-3.5 rounded-xl font-bold text-sm tracking-wider uppercase transition-all shadow-lg hover:-translate-y-0.5">
                    Mulai Petualangan
                </button>
            </div>
        </form>

        <div class="text-center mt-8 pt-5 border-t border-gray-100">
            <p class="text-sm text-gray-500">
                Sudah berlabuh sebelumnya?
                <a href="{{ route('login') }}" class="text-sky-600 font-bold hover:text-sky-800 ml-1">Masuk Di Sini</a>
            </p>
        </div>
    </div>

</x-layouts::auth>