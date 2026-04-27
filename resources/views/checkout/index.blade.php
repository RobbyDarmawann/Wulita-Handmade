<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengiriman & Pembayaran - Wulita Handmade</title>
    
    @vite(['resources/css/app.css'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#FAFAFA] text-gray-800 antialiased">
    
    <x-navbar />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12" 
         x-data="{ 
            deliveryOption: 'diantar', 
            subtotal: {{ $subtotal }},
            ongkir: 15000,
            diskonMember: {{ $membershipDiscount ?? 0 }},
            
            // Variabel untuk Form (Diambil dari akun user yang sedang login jika ada)
            inputNama: '{{ auth()->user()->name }}',
            inputPhone: '{{ auth()->user()->phone_number ?? '' }}',
            inputAddress: '{{ auth()->user()->address ?? '' }}',
            
            // Fungsi Tombol Isi Otomatis
            isiOtomatis() {
                this.inputNama = '{{ auth()->user()->name }}';
                this.inputPhone = '{{ auth()->user()->phone_number ?? '' }}';
                this.inputAddress = '{{ auth()->user()->address ?? '' }}';
            },

            get total() { 
                let totalSementara = this.deliveryOption === 'diantar' ? this.subtotal + this.ongkir : this.subtotal; 
                return totalSementara - this.diskonMember;
            }
         }">
         
        <h1 class="text-3xl font-black text-gray-900 mb-8">Pengiriman & Pembayaran</h1>

        <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            @csrf

            <div class="lg:col-span-2 space-y-8">
                
                <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                    
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-8">
                        <h2 class="text-xl font-bold text-gray-900">Detail Pengiriman</h2>
                        
                        <button type="button" @click="isiOtomatis()" 
                                class="text-sm font-bold text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200 px-4 py-2 rounded-xl transition-colors flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            Gunakan Data Profil
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Penerima <span class="text-red-500">*</span></label>
                            <input type="text" name="recipient_name" x-model="inputNama" required 
                                   class="w-full px-5 py-3.5 bg-gray-50 border border-gray-200 rounded-2xl text-gray-900 outline-none focus:bg-white focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all shadow-sm">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nomor WhatsApp <span class="text-red-500">*</span></label>
                            <input type="text" name="phone_number" x-model="inputPhone" placeholder="0812xxxxxx" required 
                                   class="w-full px-5 py-3.5 bg-gray-50 border border-gray-200 rounded-2xl text-gray-900 outline-none focus:bg-white focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all shadow-sm">
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Opsi Pengiriman <span class="text-red-500">*</span></label>
                        <select name="delivery_option" x-model="deliveryOption" 
                                class="w-full px-5 py-3.5 bg-gray-50 border border-gray-200 rounded-2xl text-gray-900 outline-none focus:bg-white focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all shadow-sm font-medium cursor-pointer">
                            <option value="diantar">Kurir Lokal (Diantar ke Alamat - Rp 15.000)</option>
                            <option value="diambil">Ambil Sendiri di Toko Wulita (Gratis)</option>
                        </select>
                    </div>

                    <div x-show="deliveryOption === 'diantar'" x-transition class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Lengkap <span class="text-red-500">*</span></label>
                        <textarea name="shipping_address" x-model="inputAddress" rows="3" placeholder="Nama Jalan, RT/RW, Desa, Kecamatan..." 
                                  class="w-full px-5 py-3.5 bg-gray-50 border border-gray-200 rounded-2xl text-gray-900 outline-none focus:bg-white focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all shadow-sm resize-none"></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Catatan Tambahan (Opsional)</label>
                        <textarea name="customer_notes" rows="2" placeholder="Cth: Tolong packing yang rapi ya..." 
                                  class="w-full px-5 py-3.5 bg-gray-50 border border-gray-200 rounded-2xl text-gray-900 outline-none focus:bg-white focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all shadow-sm resize-none"></textarea>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Metode Pembayaran</h2>
                    <select name="payment_method" required 
                            class="w-full px-5 py-3.5 bg-gray-50 border border-gray-200 rounded-2xl text-gray-900 outline-none focus:bg-white focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all shadow-sm font-medium cursor-pointer">
                        <option value="">-- Pilih Metode Pembayaran --</option>
                        <option value="BCA">Transfer Bank BCA</option>
                        <option value="BRI">Transfer Bank BRI</option>
                        <option value="QRIS">QRIS (Gopay/Dana/ShopeePay)</option>
                    </select>
                    <div class="mt-4 p-4 bg-blue-50 border border-blue-100 rounded-xl flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-sm text-blue-800">Nomor rekening dan Barcode QRIS akan ditampilkan pada halaman selanjutnya setelah pesanan dibuat.</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-amber-50 p-8 rounded-3xl border border-amber-100 sticky top-28">
                    <h2 class="text-xl font-bold text-amber-900 mb-6">Ringkasan Pesanan</h2>
                    
                    <div class="space-y-4 mb-6 max-h-60 overflow-y-auto pr-2 custom-scrollbar">
                        @foreach($cartItems as $item)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 line-clamp-1 pr-4">{{ $item->quantity }}x {{ $item->product->name }} ({{ $item->variant_name ?? 'Standar' }})</span>
                                <span class="font-bold text-gray-900 whitespace-nowrap">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                    
                    <hr class="border-amber-200 mb-6">

                    <div class="space-y-3 mb-6 text-sm">
                        <div class="flex justify-between text-amber-800">
                            <span>Subtotal Produk</span>
                            <span class="font-bold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>

                        @if(isset($discountPercentage) && $discountPercentage > 0)
                        <div class="flex justify-between items-center text-amber-700 font-bold bg-amber-100/60 p-2.5 rounded-xl -mx-2.5">
                            <span class="flex items-center gap-1.5 text-xs uppercase tracking-wider">
                                <svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 2a1 1 0 01.832.545l2.455 4.975 5.49.798a1 1 0 01.554 1.706l-3.974 3.874.938 5.467a1 1 0 01-1.45 1.054L10 17.785l-4.912 2.583a1 1 0 01-1.45-1.054l.938-5.467-3.974-3.874a1 1 0 01.554-1.706l5.49-.798 2.455-4.975A1 1 0 0110 2z" clip-rule="evenodd"/></svg>
                                Diskon {{ auth()->user()->membership_tier == 'gold' ? 'Gold' : 'Silver' }} ({{ $discountPercentage }}%)
                            </span>
                            <span class="text-green-600">-Rp {{ number_format($membershipDiscount, 0, ',', '.') }}</span>
                        </div>
                        @endif

                        <div class="flex justify-between text-amber-800" x-show="deliveryOption === 'diantar'">
                            <span>Ongkos Kirim</span>
                            <span class="font-bold">Rp 15.000</span>
                        </div>
                        <div class="flex justify-between text-amber-800" x-show="deliveryOption === 'diambil'" style="display: none;">
                            <span>Ongkos Kirim</span>
                            <span class="font-bold text-green-600">Gratis</span>
                        </div>
                    </div>
                    
                    <div class="flex justify-between mb-8 text-xl font-black text-amber-950 pt-4 border-t-2 border-amber-200">
                        <span>Total Tagihan</span>
                        <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(total)"></span>
                    </div>
                    
                    <button type="submit" class="w-full bg-amber-900 text-white py-4 rounded-2xl font-bold shadow-xl shadow-amber-900/20 hover:bg-amber-800 transition-all active:scale-95 text-lg">
                        Buat Pesanan Sekarang
                    </button>
                    <p class="text-xs text-center text-amber-700 mt-4 font-medium">Batas waktu pembayaran adalah 1 Jam setelah pesanan dibuat.</p>
                </div>
            </div>

        </form>
    </div>

</body>
</html>