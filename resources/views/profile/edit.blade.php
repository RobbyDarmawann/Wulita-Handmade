<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Wulita Handmade</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-[#FAFAFA] text-gray-800 antialiased">
    
    <x-navbar />

    <main class="max-w-xl mx-auto px-4 py-12">
        
        <div class="mb-8">
            <a href="{{ route('profile.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-amber-700 hover:text-amber-900 mb-6 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Akun Saya
            </a>
            <h1 class="text-3xl font-black text-gray-900">Edit Profil</h1>
            <p class="text-gray-500 mt-2">Perbarui data diri dan alamat pengirimanmu.</p>
        </div>

        <section class="bg-white p-8 rounded-[2rem] border border-gray-100 shadow-sm">
            <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Alamat Email</label>
                    <input type="email" value="{{ $user->email }}" readonly disabled
                           class="w-full rounded-2xl border-gray-200 bg-gray-200 text-gray-500 text-sm font-bold px-5 py-4 cursor-not-allowed outline-none">
                </div>

                <div>
                    <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-2xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-amber-400 focus:border-amber-400 text-sm font-bold text-gray-900 transition-all px-5 py-4 outline-none">
                    @error('name') <p class="text-red-500 text-xs mt-2 px-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Nomor WhatsApp / HP</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" placeholder="Contoh: 081234567890"
                           class="w-full rounded-2xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-amber-400 focus:border-amber-400 text-sm font-bold text-gray-900 transition-all px-5 py-4 outline-none">
                    @error('phone') <p class="text-red-500 text-xs mt-2 px-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Alamat Lengkap Pengiriman</label>
                    <textarea name="address" rows="3" placeholder="Nama Jalan, RT/RW, Kelurahan, Kecamatan, Kota, Provinsi, Kode Pos"
                              class="w-full rounded-2xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-amber-400 focus:border-amber-400 text-sm font-bold text-gray-900 transition-all px-5 py-4 outline-none resize-none leading-relaxed">{{ old('address', $user->address ?? '') }}</textarea>
                    @error('address') <p class="text-red-500 text-xs mt-2 px-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-amber-900 text-white py-4 rounded-2xl font-black text-sm hover:bg-amber-800 transition-colors shadow-xl shadow-amber-900/20 active:scale-[0.98] uppercase tracking-widest">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>

    </main>

</body>
</html>