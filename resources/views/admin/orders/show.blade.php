<x-admin-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-6">Detail Pesanan #{{ $order->id }}</h1>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="space-y-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <h2 class="font-bold mb-4 border-b pb-2">Informasi Pengiriman</h2>
                    <p class="text-sm"><strong>Penerima:</strong> {{ $order->recipient_name }}</p>
                    <p class="text-sm"><strong>WhatsApp:</strong> {{ $order->phone_number }}</p>
                    <p class="text-sm"><strong>Alamat:</strong> {{ $order->shipping_address ?? 'Ambil di Toko' }}</p>
                    <p class="text-sm mt-2 text-amber-600 font-bold">
                        <strong>Metode:</strong> {{ strtoupper($order->delivery_option) }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <h2 class="font-bold mb-4 border-b pb-2">Rincian Barang</h2>
                    @foreach($order->items as $item)
                        <div class="flex justify-between py-2 text-sm border-b border-gray-50 last:border-0">
                            <span>{{ $item->quantity }}x {{ $item->product_name }} ({{ $item->variant_name ?? 'Standar' }})</span>
                            <span class="font-bold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                    <div class="mt-4 text-right">
                        <p class="text-lg font-black text-amber-900">Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center">
                    <h2 class="font-bold mb-4 border-b pb-2 text-left">Bukti Transfer</h2>
                    @if($order->payment_receipt)
                        <a href="{{ Storage::url($order->payment_receipt) }}" target="_blank">
                            <img src="{{ Storage::url($order->payment_receipt) }}" class="w-full max-h-96 object-contain rounded-lg border hover:opacity-90 transition-opacity">
                        </a>
                        <p class="text-[10px] text-gray-400 mt-2 italic">*Klik gambar untuk memperbesar</p>
                    @else
                        <div class="py-20 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200">
                            <p class="text-gray-400">Belum ada bukti transfer diupload.</p>
                        </div>
                    @endif
                </div>

                <div class="bg-amber-50 p-6 rounded-xl border border-amber-100">
                    <h2 class="font-bold mb-4">Verifikasi & Update Status</h2>
                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                        @csrf @method('PATCH')
                        
                        <select name="status" class="w-full px-4 py-2 border rounded-xl focus:ring-amber-500 mb-4">
                            <option value="menunggu pembayaran" {{ $order->status == 'menunggu pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                            <option value="dibayar" {{ $order->status == 'dibayar' ? 'selected' : '' }}>Sudah Dibayar (Menunggu Konfirmasi)</option>
                            <option value="dikemas" {{ $order->status == 'dikemas' ? 'selected' : '' }}>Pesanan Sedang Dikemas / Diproses</option>

                            @if($order->delivery_option == 'diambil')
                                <option value="siap_diambil" {{ $order->status == 'siap_diambil' ? 'selected' : '' }}>Siap Diambil di Toko</option>
                            @else
                                <option value="sedang_dikirim" {{ $order->status == 'sedang_dikirim' ? 'selected' : '' }}>Sedang Dikirim (Kurir)</option>
                            @endif

                            <option value="pesanan selesai" {{ $order->status == 'pesanan selesai' ? 'selected' : '' }}>Pesanan Selesai</option>
                        </select>
                        
                        <button type="submit" class="w-full bg-amber-900 text-white py-3 rounded-xl font-bold hover:bg-amber-800 active:scale-[0.98] transition-all">
                            Update Status Pesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>