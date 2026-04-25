<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nilai Pesanan - Wulita Handmade</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-[#FAFAFA] text-gray-800 antialiased">
    
    <x-navbar />

    <main class="max-w-3xl mx-auto px-4 py-12">
        
        <div class="mb-8">
            <a href="{{ route('dashboard') }}" class="text-sm font-bold text-amber-700 hover:text-amber-900 mb-4 inline-block">&larr; Kembali ke Dashboard</a>
            <h1 class="text-3xl font-black text-gray-900">Nilai Pesanan #{{ $order->id }}</h1>
            <p class="text-gray-500 mt-1">Bagikan pengalamanmu memakai kerajinan tangan dari kami.</p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6 font-bold">
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-6">
            @foreach($order->items as $item)
                <div class="bg-white rounded-3xl p-6 md:p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row gap-8">
                    
                    <div class="w-full md:w-1/3 text-center md:text-left">
                        <img src="{{ Storage::url($item->product->image) }}" class="w-32 h-32 md:w-full md:h-48 object-cover rounded-2xl mx-auto md:mx-0 mb-4 border border-gray-100">
                        <h3 class="font-bold text-gray-900 text-lg leading-tight">{{ $item->product_name }}</h3>
                        @if($item->variant_name)
                            <p class="text-xs font-bold text-amber-600 uppercase tracking-widest mt-1">Varian: {{ $item->variant_name }}</p>
                        @endif
                    </div>

                    <div class="w-full md:w-2/3">
                        @if(in_array($item->product_id, $reviewedProductIds))
                            <div class="h-full flex flex-col items-center justify-center bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200 py-10">
                                <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mb-3">
                                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <p class="font-bold text-gray-600">Sudah Diulas</p>
                                <p class="text-xs text-gray-400">Terima kasih atas ulasanmu!</p>
                            </div>
                        @else
                            <form action="{{ route('reviews.store', ['order' => $order->id, 'product' => $item->product_id]) }}" 
      method="POST" 
      enctype="multipart/form-data" 
      class="space-y-6"> @csrf
    
    <div class="group">
        <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
            Berapa Bintang?
        </label>
        <div class="relative">
            <select name="rating" required 
                    class="w-full rounded-2xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-amber-400 focus:border-amber-400 text-sm font-bold text-gray-800 transition-all px-4 py-4 cursor-pointer appearance-none">
                <option value="5">⭐⭐⭐⭐⭐ (Sangat Puas)</option>
                <option value="4">⭐⭐⭐⭐ (Puas)</option>
                <option value="3">⭐⭐⭐ (Cukup)</option>
                <option value="2">⭐⭐ (Kurang)</option>
                <option value="1">⭐ (Sangat Kurang)</option>
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </div>
        </div>
    </div>

    <div class="group">
        <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
            Komentar Ulasan
        </label>
        <textarea name="comment" rows="4" 
                  placeholder="Ceritakan kualitas bahan dan detail kerajinan tangan ini..." 
                  class="w-full rounded-2xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-amber-400 focus:border-amber-400 text-sm leading-relaxed transition-all p-5 resize-none outline-none"
        ></textarea>
    </div>

    <div class="group">
        <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">
            Lampirkan Foto Produk
        </label>
        <div class="relative bg-gray-50 border-2 border-dashed border-gray-200 rounded-2xl p-4 hover:bg-amber-50 hover:border-amber-200 transition-colors">
            <input type="file" name="image" accept="image/png, image/jpeg, image/jpg" 
                   class="w-full text-xs text-gray-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-amber-900 file:text-white hover:file:bg-amber-800 cursor-pointer">
        </div>
        <p class="text-[10px] text-gray-400 mt-2 px-1">* Format: JPG, PNG (Maks 2MB)</p>
    </div>

    <div class="pt-2">
        <button type="submit" 
                class="w-full bg-amber-900 text-white py-4 rounded-2xl font-black text-sm shadow-xl shadow-amber-900/20 hover:bg-amber-800 active:scale-[0.98] transition-all tracking-widest uppercase">
            Kirim Ulasan Sekarang
        </button>
    </div>
</form>
                        @endif
                    </div>

                </div>
            @endforeach
        </div>
    </main>
</body>
</html>