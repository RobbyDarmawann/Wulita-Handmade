<x-admin-layout>
    <x-slot name="title">Edit Produk</x-slot>
    <x-slot name="header">Edit: {{ $product->name }}</x-slot>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-6">
                
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <span class="w-8 h-8 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center text-sm">1</span>
                        Informasi Dasar
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Produk</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" required 
                                   class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-amber-500">
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi</label>
                            <textarea name="description" rows="5" required
                                      class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-amber-500">{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-2 flex items-center gap-2">
                        <span class="w-8 h-8 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center text-sm">2</span>
                        Manajemen Varian
                    </h3>
                    <p class="text-sm text-gray-500 mb-6 pl-10">Kosongkan kolom 'Harga Opsional' jika harganya sama dengan harga utama produk.</p>
                    
                    <div id="variant-container" class="space-y-6">
                        @foreach($product->variants as $index => $variant)
                            <div class="variant-item grid grid-cols-1 md:grid-cols-4 gap-4 bg-amber-50/50 p-4 rounded-2xl border border-amber-100 items-center relative transition-all">
                                
                                <button type="button" onclick="removeExistingVariant(this)" class="absolute -top-3 -right-3 w-8 h-8 bg-white border border-red-200 text-red-500 rounded-full flex items-center justify-center hover:bg-red-500 hover:text-white hover:border-red-500 transition-colors shadow-sm z-10" title="Hapus Varian">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>

                                <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant->id }}">
                                <input type="hidden" name="variants[{{ $index }}][delete]" class="delete-flag" value="0">
                                
                                <input type="text" name="variants[{{ $index }}][name]" value="{{ $variant->name }}" placeholder="Nama Varian" class="px-4 py-2 rounded-xl border-gray-200" required>
                                
                                <input type="number" name="variants[{{ $index }}][price]" 
                                       value="{{ $variant->price == $product->price ? '' : $variant->price }}" 
                                       placeholder="Harga Opsional" class="px-4 py-2 rounded-xl border-gray-200">
                                
                                <input type="number" name="variants[{{ $index }}][stock]" value="{{ $variant->stock }}" placeholder="Stok" class="variant-stock px-4 py-2 rounded-xl border-gray-200" oninput="calculateTotalStock()" required>
                                
                                <div class="flex items-center gap-2">
                                    @if($variant->image)
                                        <img src="{{ Storage::url($variant->image) }}" class="w-10 h-10 rounded-lg object-cover border border-gray-200">
                                    @endif
                                    <input type="file" name="variants[{{ $index }}][image]" class="text-[10px] w-full">
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <button type="button" onclick="addVariant()" class="mt-6 text-amber-700 font-bold text-sm flex items-center gap-2 hover:text-amber-900 transition-colors">
                        + Tambah Varian Baru
                    </button>
                </div>
                
            </div> 
            
            <div class="lg:col-span-1 space-y-6">
                
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Foto Utama Produk</h3>
                    
                    @if($product->image)
                        <div class="mb-4 rounded-2xl overflow-hidden h-40 border border-gray-200">
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        </div>
                        <p class="text-xs text-amber-600 font-bold mb-2">Upload foto baru untuk mengganti gambar di atas:</p>
                    @endif

                    <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Kategori</label>
                        <select name="category_id" required class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-amber-500">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Harga Utama (Rp)</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" required 
                               class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-amber-500 font-bold text-xl text-amber-900">
                    </div>
                    
                    <div class="mb-6 p-4 bg-red-50 rounded-2xl border border-red-100">
                        <label class="block text-sm font-bold text-red-900 mb-2">Harga Diskon / Promo (Opsional)</label>
                        <input type="number" name="discount_price" value="{{ old('discount_price', $product->discount_price) }}" placeholder="Kosongkan jika tak ada promo" 
                               class="w-full px-5 py-3 bg-white border-none rounded-xl focus:ring-2 focus:ring-red-500 font-bold text-lg text-red-600 shadow-sm">
                        <p class="text-[10px] text-red-700 mt-2">*Otomatis tampil sebagai barang promo jika diisi lebih murah dari Harga Utama.</p>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Stok Total (Otomatis)</label>
                        <input type="number" name="stock" id="total-stock" value="{{ old('stock', $product->stock) }}" readonly 
                               class="w-full px-5 py-3 bg-gray-200 border border-gray-300 rounded-2xl focus:outline-none text-gray-500 font-bold cursor-not-allowed">
                        <p class="text-[10px] text-gray-400 mt-1">*Dihitung otomatis berdasarkan varian.</p>
                    </div>
                </div>

                <button type="submit" class="w-full bg-amber-900 text-white py-4 rounded-3xl font-bold shadow-lg hover:bg-amber-800 transition-colors">
                    Simpan Perubahan
                </button>
                
                <a href="{{ route('admin.products.index') }}" class="block text-center mt-4 text-sm text-gray-500 hover:text-gray-700 font-semibold">
                    Batalkan
                </a>
            </div> 
        </div>
    </form>

    <script>
        function calculateTotalStock() {
            let total = 0;
            const stockInputs = document.querySelectorAll('.variant-stock');
            
            stockInputs.forEach(function(input) {
                // Jangan hitung stok dari varian yang sudah ditandai untuk dihapus
                if (input.closest('.variant-item').style.display !== 'none') {
                    total += parseInt(input.value) || 0; 
                }
            });
            
            document.getElementById('total-stock').value = total;
        }

        // FITUR BARU: Hapus varian yang sudah ada di DB
        function removeExistingVariant(btn) {
            if(confirm('Yakin ingin menghapus varian ini?')) {
                const item = btn.closest('.variant-item');
                item.style.display = 'none'; // Sembunyikan dari UI
                item.querySelector('.delete-flag').value = '1'; // Tandai untuk dihapus di controller
                
                // Hilangkan kewajiban isi form agar bisa disubmit
                const inputs = item.querySelectorAll('input[required]');
                inputs.forEach(input => input.removeAttribute('required'));

                calculateTotalStock(); // Hitung ulang stok
            }
        }

        function addVariant() {
            const container = document.getElementById('variant-container');
            const uniqueId = Date.now(); 

            const html = `
                <div class="variant-item grid grid-cols-1 md:grid-cols-4 gap-4 bg-gray-50 p-4 rounded-2xl border border-gray-200 items-center mt-4 animate-fadeIn relative">
                    
                    <button type="button" onclick="this.closest('.variant-item').remove(); calculateTotalStock();" class="absolute -top-3 -right-3 w-8 h-8 bg-white border border-red-200 text-red-500 rounded-full flex items-center justify-center hover:bg-red-500 hover:text-white hover:border-red-500 transition-colors shadow-sm z-10" title="Hapus Varian">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>

                    <input type="text" name="variants[${uniqueId}][name]" placeholder="Varian Baru" class="px-4 py-2 rounded-xl border-gray-200" required>
                    
                    <input type="number" name="variants[${uniqueId}][price]" placeholder="Harga Opsional" class="px-4 py-2 rounded-xl border-gray-200">
                    
                    <input type="number" name="variants[${uniqueId}][stock]" placeholder="Stok" class="variant-stock px-4 py-2 rounded-xl border-gray-200" oninput="calculateTotalStock()" required>
                    <input type="file" name="variants[${uniqueId}][image]" class="text-[10px] w-full">
                </div>
            `;
            
            container.insertAdjacentHTML('beforeend', html);
        }
    </script>
</x-admin-layout>