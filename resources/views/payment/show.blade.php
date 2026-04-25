<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selesaikan Pembayaran - Wulita Handmade</title>
    @vite(['resources/css/app.css'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#FAFAFA] text-gray-800 antialiased" 
      x-data="paymentTimer('{{ $order->created_at->addHour()->toIso8601String() }}')">
    
    <x-navbar />

    <main class="max-w-3xl mx-auto px-4 py-12">
        
        @if ($errors->any() || session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl mb-6 shadow-sm">
                <ul class="font-bold text-sm list-disc list-inside">
                    @if(session('error')) <li>{{ session('error') }}</li> @endif
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-3xl border border-gray-100 shadow-xl overflow-hidden">
            
            @if($order->status === 'menunggu pembayaran')
                
                <div class="bg-amber-900 p-8 text-center text-white transition-colors duration-500" :class="isExpired ? 'bg-red-900' : 'bg-amber-900'">
                    <p class="text-amber-200 text-sm font-bold uppercase tracking-widest mb-2" x-text="isExpired ? 'PESANAN KADALUARSA' : 'Batas Waktu Pembayaran'"></p>
                    <div class="text-5xl font-black tracking-tighter" x-text="timeLeft">00:00:00</div>
                    <p class="mt-4 text-xs text-amber-100/70" x-show="!isExpired">Segera bayar sebelum pesanan kamu dibatalkan otomatis oleh sistem.</p>
                </div>

                <div class="p-8">
                    <div class="text-center mb-10">
                        <p class="text-gray-500 mb-1">Total yang harus dibayar:</p>
                        <h2 class="text-4xl font-black text-amber-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</h2>
                    </div>

                    <div class="bg-gray-50 p-6 rounded-2xl mb-8">
                        <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            Instruksi Transfer {{ $order->payment_method }}
                        </h3>

                        @if($order->payment_method === 'BCA')
                            <div class="flex justify-between items-center bg-white p-4 rounded-xl border border-gray-200">
                                <div>
                                    <p class="text-xs text-gray-400 uppercase font-bold">No. Rekening BCA</p>
                                    <p class="text-xl font-mono font-bold text-gray-900">8901 2345 67</p>
                                    <p class="text-sm text-gray-600">a/n Wulita Handmade</p>
                                </div>
                            </div>
                        @elseif($order->payment_method === 'QRIS')
                            <div class="text-center bg-white p-4 rounded-xl border border-gray-200">
                                <p class="text-xs text-gray-400 uppercase font-bold mb-3">Scan QRIS Wulita</p>
                                <div class="w-48 h-48 bg-gray-200 mx-auto rounded-lg flex items-center justify-center border-4 border-gray-100">
                                    <span class="text-[10px] text-gray-400 font-bold">[ QRIS BARCODE HERE ]</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    <form action="{{ route('payment.update', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-show="!isExpired">
                        @csrf @method('PUT')
                        
                        <div x-data="{ fileName: '' }">
                            <label class="block text-sm font-bold text-gray-700 mb-3">Upload Bukti Transfer (Foto/Screenshot)</label>
                            
                            <div class="relative border-2 border-dashed border-gray-200 rounded-2xl p-8 hover:border-amber-400 transition-colors text-center bg-gray-50" :class="fileName ? 'bg-amber-50 border-amber-400' : ''">
                                
                                <input type="file" name="payment_receipt" required accept="image/png, image/jpeg, image/jpg" 
                                       @change="fileName = $event.target.files[0] ? $event.target.files[0].name : ''"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                
                                <div class="space-y-2">
                                    <svg class="w-10 h-10 mx-auto transition-colors" :class="fileName ? 'text-amber-500' : 'text-gray-300'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    
                                    <p class="text-sm font-bold" :class="fileName ? 'text-amber-700' : 'text-gray-500'" x-text="fileName ? 'File Dipilih: ' + fileName : 'Klik atau tarik foto ke sini'"></p>
                                    <p class="text-[10px] text-gray-400" x-show="!fileName">JPG, PNG atau JPEG (Maks. 2MB)</p>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-amber-900 text-white py-5 rounded-3xl font-bold text-lg shadow-xl shadow-amber-900/20 hover:bg-amber-800 transition-all">
                            Kirim Bukti Pembayaran
                        </button>
                    </form>

                    <div x-show="isExpired" style="display: none;" class="text-center mt-6">
                        <p class="text-red-500 font-bold mb-4">Maaf, pesanan ini telah dibatalkan karena melewati batas waktu.</p>
                        <a href="{{ route('dashboard') }}" class="inline-block bg-gray-200 text-gray-800 px-8 py-3 rounded-xl font-bold hover:bg-gray-300">Kembali ke Dashboard</a>
                    </div>
                </div>

            @else
                <div class="p-16 text-center">
                    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h2 class="text-3xl font-black text-gray-900 mb-4">Pembayaran Sedang Diverifikasi</h2>
                    <p class="text-gray-500 mb-8">Terima kasih! Bukti transfer kamu berhasil dikirim dan sedang dicek oleh tim Wulita Handmade.</p>
                    <a href="{{ route('dashboard') }}" class="inline-block bg-amber-900 text-white px-8 py-4 rounded-2xl font-bold hover:bg-amber-800 shadow-xl shadow-amber-900/20">
                        Cek Status di Dashboard
                    </a>
                </div>
            @endif

        </div>
    </main>

    <script>
        function paymentTimer(expiryDate) {
            return {
                expiry: new Date(expiryDate).getTime(),
                timeLeft: 'Menghitung...',
                isExpired: false,
                init() {
                    let timerInterval = setInterval(() => {
                        let now = new Date().getTime();
                        let diff = this.expiry - now;

                        if (diff <= 0) {
                            this.timeLeft = '00:00:00';
                            this.isExpired = true;
                            clearInterval(timerInterval);
                            return;
                        }

                        let hours = Math.floor(diff / (1000 * 60 * 60));
                        let minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                        let seconds = Math.floor((diff % (1000 * 60)) / 1000);

                        this.timeLeft = 
                            String(hours).padStart(2, '0') + ':' + 
                            String(minutes).padStart(2, '0') + ':' + 
                            String(seconds).padStart(2, '0');
                    }, 1000);
                }
            }
        }
    </script>
</body>
</html>