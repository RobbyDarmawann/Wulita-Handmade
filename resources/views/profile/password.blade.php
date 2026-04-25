<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Password - Wulita Handmade</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-[#FAFAFA] text-gray-800 antialiased">
    <x-navbar />
    <main class="max-w-xl mx-auto px-4 py-12">
        <div class="mb-8">
            <a href="{{ route('profile.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-amber-700 hover:text-amber-900 mb-6">
                &larr; Kembali ke Profil
            </a>
            <h1 class="text-3xl font-black text-gray-900">Ubah Password</h1>
            <p class="text-gray-500 mt-2">Pastikan gunakan password yang kuat dan unik.</p>
        </div>

        <div class="bg-white p-8 rounded-[2rem] border border-gray-100 shadow-sm">
            <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Password Saat Ini</label>
                    <input type="password" name="current_password" required class="w-full rounded-2xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-amber-400 p-4 text-sm outline-none transition-all">
                    @error('current_password') <p class="text-red-500 text-xs mt-2 px-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Password Baru</label>
                    <input type="password" name="password" required class="w-full rounded-2xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-amber-400 p-4 text-sm outline-none transition-all">
                    @error('password') <p class="text-red-500 text-xs mt-2 px-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" required class="w-full rounded-2xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-amber-400 p-4 text-sm outline-none transition-all">
                </div>

                <button type="submit" class="w-full bg-amber-900 text-white py-4 rounded-2xl font-black text-sm shadow-xl shadow-amber-900/20 hover:bg-amber-800 transition-all active:scale-95">
                    SIMPAN PASSWORD BARU
                </button>
            </form>
        </div>
    </main>
</body>
</html>