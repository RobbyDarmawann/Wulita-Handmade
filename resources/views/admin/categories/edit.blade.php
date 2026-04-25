<x-admin-layout>
    <x-slot name="title">Edit Kategori</x-slot>
    <x-slot name="header">Edit Kategori: {{ $category->name }}</x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-100">
            
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-800">Ubah Data Kategori</h3>
                <a href="{{ route('admin.categories.index') }}" class="text-sm font-medium text-gray-500 hover:text-amber-700 transition-colors">
                    &larr; Kembali
                </a>
            </div>
            
            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="mb-5">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                    <input type="text" name="name" id="name" required value="{{ old('name', $category->name) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 outline-none transition-all">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-8">
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Gambar Kategori (Opsional)</label>
                    
                    @if($category->image)
                        <div class="mb-4">
                            <p class="text-xs text-gray-500 mb-2">Gambar saat ini:</p>
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="h-32 w-32 object-cover rounded-xl border border-gray-200">
                        </div>
                    @endif

                    <input type="file" name="image" id="image" accept="image/*"
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 transition-all">
                    <p class="text-xs text-gray-400 mt-2">*Biarkan kosong jika tidak ingin mengubah gambar.</p>
                    @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <div class="flex gap-4">
                    <button type="submit" class="flex-1 bg-amber-900 hover:bg-amber-800 text-white font-bold py-3 rounded-xl transition-colors shadow-md">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>