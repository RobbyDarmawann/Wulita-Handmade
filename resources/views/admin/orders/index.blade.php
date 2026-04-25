<x-admin-layout>
    <x-slot name="title">Daftar Pesanan</x-slot>

    <div class="p-6 max-w-7xl mx-auto">
        
        <div class="bg-white p-6 md:p-8 rounded-3xl border border-gray-100 shadow-sm mb-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <h1 class="text-2xl font-black text-gray-900">Daftar Pesanan</h1>
                    <p class="text-sm text-gray-500 mt-1">Kelola dan pantau semua transaksi pelanggan.</p>
                </div>

                <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-col sm:flex-row w-full md:w-auto items-end gap-3">
                    
                    <div class="w-full sm:w-auto">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Pencarian</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="ID atau Nama..." 
                                   class="w-full sm:w-64 pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-all">
                        </div>
                    </div>
                    
                    <div class="w-full sm:w-auto">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Filter Status</label>
                        <select name="status" class="w-full bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold text-gray-700 py-2.5 pl-4 pr-10 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-all cursor-pointer">
                            <option value="semua" {{ request('status') == 'semua' ? 'selected' : '' }}>Semua Status</option>
                            <option value="menunggu pembayaran" {{ request('status') == 'menunggu pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                            <option value="dibayar" {{ request('status') == 'dibayar' ? 'selected' : '' }}>Dibayar</option>
                            <option value="dikemas" {{ request('status') == 'dikemas' ? 'selected' : '' }}>Dikemas</option>
                            <option value="siap_diambil" {{ request('status') == 'siap_diambil' ? 'selected' : '' }}>Siap Diambil</option>
                            <option value="sedang_dikirim" {{ request('status') == 'sedang_dikirim' ? 'selected' : '' }}>Sedang Dikirim</option>
                            <option value="pesanan selesai" {{ request('status') == 'pesanan selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="w-full sm:w-auto bg-amber-900 text-white px-6 py-2.5 rounded-xl font-bold shadow-md shadow-amber-900/10 hover:bg-amber-800 hover:shadow-lg transition-all border border-transparent">
                        Cari & Filter
                    </button>
                    
                    @if(request('search') || request('status'))
                        <a href="{{ route('admin.orders.index') }}" class="w-full sm:w-auto bg-gray-100 text-gray-600 px-4 py-2.5 rounded-xl font-bold hover:bg-gray-200 transition-all text-center">
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-wider">Order ID / Waktu</th>
                            <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-wider">Pelanggan</th>
                            <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-wider">Status</th>
                            <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-wider text-right">Total</th>
                            <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($orders as $order)
                            <tr class="hover:bg-amber-50/30 transition-colors">
                                <td class="py-4 px-6">
                                    <p class="font-black text-amber-900 text-sm">#ORD-{{ $order->id }}</p>
                                    <p class="text-[11px] text-gray-500 mt-1">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                </td>
                                
                                <td class="py-4 px-6">
                                    <p class="font-bold text-gray-800 text-sm">{{ $order->recipient_name }}</p>
                                    <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded-md {{ $order->delivery_option == 'diambil' ? 'bg-sky-50 text-sky-700 border border-sky-100' : 'bg-indigo-50 text-indigo-700 border border-indigo-100' }}">
                                        {{ strtoupper($order->delivery_option) }}
                                    </span>
                                </td>

                                <td class="py-4 px-6">
                                    @php
                                        $statusClasses = [
                                            'menunggu pembayaran' => 'bg-gray-100 text-gray-600 border-gray-200',
                                            'dibayar'             => 'bg-blue-100 text-blue-800 border-blue-200',
                                            'dikemas'             => 'bg-purple-100 text-purple-800 border-purple-200',
                                            'siap_diambil'        => 'bg-sky-100 text-sky-800 border-sky-300 font-black',
                                            'sedang_dikirim'      => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                                            'pesanan selesai'     => 'bg-green-100 text-green-800 border-green-200',
                                            'dibatalkan'          => 'bg-red-100 text-red-800 border-red-200',
                                        ];
                                        $class = $statusClasses[strtolower($order->status)] ?? 'bg-gray-100 text-gray-800';
                                    @endphp
                                    <span class="px-3 py-1 text-[10px] font-bold rounded-full border {{ $class }} uppercase tracking-wider">
                                        {{ str_replace('_', ' ', $order->status) }}
                                    </span>
                                </td>

                                <td class="py-4 px-6 text-right">
                                    <p class="font-bold text-gray-900 text-sm">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                </td>

                                <td class="py-4 px-6 text-center">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex items-center justify-center p-2 bg-amber-50 text-amber-700 hover:bg-amber-600 hover:text-white rounded-lg transition-colors border border-amber-200 hover:border-amber-600" title="Lihat & Proses Pesanan">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-16 text-center">
                                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    </div>
                                    <p class="text-gray-900 font-bold text-lg mb-1">Pesanan Tidak Ditemukan</p>
                                    <p class="text-gray-500 text-sm">Coba gunakan kata kunci atau status yang berbeda.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($orders->hasPages())
                <div class="p-4 border-t border-gray-50 bg-gray-50/50">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
        
    </div>
</x-admin-layout>