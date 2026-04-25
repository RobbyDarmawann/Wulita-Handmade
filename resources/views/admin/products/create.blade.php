<x-admin-layout>
    <x-slot name="title">Tambah Produk Baru</x-slot>
    <x-slot name="header">Buat Produk Baru</x-slot>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <span class="w-8 h-8 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center text-sm">1</span>
                        Informasi Dasar Produk
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Produk</label>
                            <input type="text" name="name" required placeholder="Contoh: Gelang Sulam Karawo Emas" 
                                   class="w-full px-5 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-amber-500 transition-all">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Lengkap</label>
                            <textarea name="description" rows="5" placeholder="Ceritakan keunikan produk buatan tangan ini..."
                                      class="w-full px-5 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-amber-500 transition-all"></textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-2 flex items-center gap-2">
                        <span class="w-8 h-8 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center text-sm">2</span>
                        Varian Produk (Opsional)
                    </h3>
                    <p class="text-sm text-gray-500 mb-6 pl-10">Gunakan jika produk memiliki ukuran, warna, atau tipe berbeda.</p>
                    
                    <div id="variant-container" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 bg-gray-50 p-4 rounded-2xl border border-gray-100 items-center">
                            <input type="text" name="variants[0][name]" placeholder="Nama Varian (Misal: Merah)" class="px-4 py-2 rounded-xl border-gray-200">
                            <input type="number" name="variants[0][price]" placeholder="Harga Khusus" class="px-4 py-2 rounded-xl border-gray-200">
                            <input type="number" name="variants[0][stock]" placeholder="Stok" class="px-4 py-2 rounded-xl border-gray-200">
                            <input type="file" name="variants[0][image]" accept="image/*" class="text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:bg-amber-100 file:text-amber-700">
                        </div>
                    </div>
                    
                    <button type="button" onclick="addVariant()" class="mt-4 text-amber-700 font-bold text-sm flex items-center gap-2 hover:text-amber-900">
                        + Tambah Varian Lainnya
                    </button>
                </div>
            </div>

            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Foto Produk</h3>
                    <div class="border-2 border-dashed border-gray-200 rounded-3xl p-4 text-center hover:border-amber-400 transition-colors group cursor-pointer">
                        <input type="file" name="image" class="hidden" id="product-image" onchange="previewImage(event)">
                        <label for="product-image" class="cursor-pointer">
                            <div id="image-preview" class="h-40 bg-gray-50 rounded-2xl flex flex-col items-center justify-center text-gray-400">
                                <svg class="w-10 h-10 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="text-xs">Klik untuk upload foto utama</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Kategori</label>
                        <select name="category_id" required class="w-full px-5 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-amber-500">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Harga Dasar (Rp)</label>
                        <input type="number" name="price" required placeholder="0" 
                               class="w-full px-5 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-amber-500 font-bold text-xl text-amber-900">
                    </div>

                    <div class="flex items-center gap-3 p-4 bg-amber-50 rounded-2xl">
                        <input type="checkbox" name="is_promo" id="is_promo" class="w-5 h-5 text-amber-600 rounded focus:ring-amber-500">
                        <label for="is_promo" class="text-sm font-bold text-amber-900">Tampilkan di Promo Utama</label>
                    </div>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-amber-900 to-amber-950 text-white py-4 rounded-3xl font-bold shadow-lg shadow-amber-900/20 hover:scale-[1.02] transition-transform">
                    Terbitkan Produk
                </button>
            </div>
        </div>
    </form>

    <script>
let variantCount = 1;
        function addVariant() {
            const container = document.getElementById('variant-container');
            const html = `
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 bg-gray-50 p-4 rounded-2xl border border-gray-100 animate-fadeIn items-center mt-4">
                    <input type="text" name="variants[${variantCount}][name]" placeholder="Nama Varian" class="px-4 py-2 rounded-xl border-gray-200">
                    <input type="number" name="variants[${variantCount}][price]" placeholder="Harga Khusus" class="px-4 py-2 rounded-xl border-gray-200">
                    <input type="number" name="variants[${variantCount}][stock]" placeholder="Stok" class="px-4 py-2 rounded-xl border-gray-200">
                    <input type="file" name="variants[${variantCount}][image]" accept="image/*" class="text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:bg-amber-100 file:text-amber-700">
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            variantCount++;
        }

        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById('image-preview');
                output.innerHTML = `<img src="${reader.result}" class="h-full w-full object-cover rounded-2xl">`;
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</x-admin-layout>