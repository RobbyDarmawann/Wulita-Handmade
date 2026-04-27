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
                    
                    <div id="variant-container" class="space-y-6">
                        <div class="variant-item grid grid-cols-1 md:grid-cols-4 gap-4 bg-gray-50 p-4 rounded-2xl border border-gray-200 items-center relative transition-all">
                            
                            <button type="button" onclick="this.closest('.variant-item').remove(); calculateTotalStock();" class="absolute -top-3 -right-3 w-8 h-8 bg-white border border-red-200 text-red-500 rounded-full flex items-center justify-center hover:bg-red-500 hover:text-white hover:border-red-500 transition-colors shadow-sm z-10" title="Hapus Varian">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>

                            <input type="text" name="variants[0][name]" placeholder="Nama Varian (Misal: Merah)" class="px-4 py-2 rounded-xl border-gray-200">
                            <input type="number" name="variants[0][price]" placeholder="Harga Khusus" class="px-4 py-2 rounded-xl border-gray-200">
                            <input type="number" name="variants[0][stock]" placeholder="Stok" class="variant-stock px-4 py-2 rounded-xl border-gray-200" oninput="calculateTotalStock()">
                            <input type="file" name="variants[0][image]" accept="image/*" class="text-[10px] text-gray-500 w-full">
                        </div>
                    </div>
                    
                    <button type="button" onclick="addVariant()" class="mt-6 text-amber-700 font-bold text-sm flex items-center gap-2 hover:text-amber-900 transition-colors">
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
                        <label class="block text-sm font-bold text-gray-700 mb-2">Harga Normal (Rp)</label>
                        <input type="number" name="price" required placeholder="0" 
                               class="w-full px-5 py-3 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-amber-500 font-bold text-xl text-amber-900">
                    </div>

                    <div class="mb-6 p-4 bg-red-50 rounded-2xl border border-red-100">
                        <label class="block text-sm font-bold text-red-900 mb-2">Harga Diskon / Promo (Opsional)</label>
                        <input type="number" name="discount_price" placeholder="Kosongkan jika tak ada promo" 
                               class="w-full px-5 py-3 bg-white border-none rounded-xl focus:ring-2 focus:ring-red-500 font-bold text-lg text-red-600 shadow-sm">
                        <p class="text-[10px] text-red-700 mt-2">*Otomatis tampil sebagai barang promo jika diisi lebih murah dari Harga Normal.</p>
                        @error('discount_price') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Stok Total (Otomatis)</label>
                        <input type="number" name="stock" id="total-stock" value="0" readonly 
                               class="w-full px-5 py-3 bg-gray-200 border border-gray-300 rounded-2xl focus:outline-none text-gray-500 font-bold cursor-not-allowed">
                        <p class="text-[10px] text-gray-400 mt-1">*Dihitung otomatis berdasarkan jumlah varian yang diinput.</p>
                    </div>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-amber-900 to-amber-950 text-white py-4 rounded-3xl font-bold shadow-lg shadow-amber-900/20 hover:scale-[1.02] transition-transform">
                    Terbitkan Produk
                </button>
            </div>
        </div>
    </form>

    <script>
        function calculateTotalStock() {
            let total = 0;
            const stockInputs = document.querySelectorAll('.variant-stock');
            
            stockInputs.forEach(function(input) {
                if (input.closest('.variant-item').style.display !== 'none') {
                    total += parseInt(input.value) || 0; 
                }
            });
            
            document.getElementById('total-stock').value = total;
        }

        function addVariant() {
            const container = document.getElementById('variant-container');
            const uniqueId = Date.now(); 

            const html = `
                <div class="variant-item grid grid-cols-1 md:grid-cols-4 gap-4 bg-gray-50 p-4 rounded-2xl border border-gray-200 items-center mt-4 animate-fadeIn relative transition-all">
                    
                    <button type="button" onclick="this.closest('.variant-item').remove(); calculateTotalStock();" class="absolute -top-3 -right-3 w-8 h-8 bg-white border border-red-200 text-red-500 rounded-full flex items-center justify-center hover:bg-red-500 hover:text-white hover:border-red-500 transition-colors shadow-sm z-10" title="Hapus Varian">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>

                    <input type="text" name="variants[${uniqueId}][name]" placeholder="Nama Varian" class="px-4 py-2 rounded-xl border-gray-200" required>
                    <input type="number" name="variants[${uniqueId}][price]" placeholder="Harga Khusus" class="px-4 py-2 rounded-xl border-gray-200">
                    <input type="number" name="variants[${uniqueId}][stock]" placeholder="Stok" class="variant-stock px-4 py-2 rounded-xl border-gray-200" oninput="calculateTotalStock()" required>
                    <input type="file" name="variants[${uniqueId}][image]" accept="image/*" class="text-[10px] text-gray-500 w-full">
                </div>
            `;
            
            container.insertAdjacentHTML('beforeend', html);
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