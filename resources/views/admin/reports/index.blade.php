<x-admin-layout>
    <x-slot name="title">Laporan Penjualan</x-slot>

    <div class="p-6 max-w-7xl mx-auto">
        
        <div class="bg-white p-6 md:p-8 rounded-3xl border border-gray-100 shadow-sm mb-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <h1 class="text-2xl font-black text-gray-900">Laporan & Analitik</h1>
                    <p class="text-sm text-gray-500 mt-1">Pantau performa penjualan Wulita Handmade per periode.</p>
                </div>

                <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-wrap items-end gap-3">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Bulan</label>
                        <select name="month" class="bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold text-gray-700 py-2.5 pl-4 pr-10 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-all cursor-pointer">
                            @foreach(range(1, 12) as $m)
                                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Tahun</label>
                        <select name="year" class="bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold text-gray-700 py-2.5 pl-4 pr-10 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-all cursor-pointer">
                            @php $currentYear = date('Y'); @endphp
                            @for($y = $currentYear; $y >= $currentYear - 3; $y--)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <button type="submit" class="bg-amber-900 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-amber-800 transition-colors shadow-md active:scale-95">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('admin.reports.export', ['month' => $month, 'year' => $year]) }}" class="bg-green-600 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-green-700 transition-colors shadow-md active:scale-95 flex items-center gap-2 ml-auto md:ml-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Export Excel
                    </a>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm relative overflow-hidden group">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-amber-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative z-10">
                    <p class="text-sm font-bold text-gray-500 mb-1">Total Pemasukan</p>
                    <h3 class="text-3xl font-black text-gray-900">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm relative overflow-hidden group">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative z-10">
                    <p class="text-sm font-bold text-gray-500 mb-1">Total Pesanan Selesai</p>
                    <h3 class="text-3xl font-black text-gray-900">{{ number_format($totalTransactions, 0, ',', '.') }} <span class="text-sm text-gray-400 font-medium">Transaksi</span></h3>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm relative overflow-hidden group">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-green-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative z-10">
                    <p class="text-sm font-bold text-gray-500 mb-1">Produk Terjual</p>
                    <h3 class="text-3xl font-black text-gray-900">{{ number_format($totalProductsSold, 0, ',', '.') }} <span class="text-sm text-gray-400 font-medium">Pcs</span></h3>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <div class="lg:col-span-2">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden h-full">
                    <div class="p-6 border-b border-gray-100 flex items-center gap-3">
                        <div class="w-10 h-10 bg-amber-100 text-amber-900 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900">Rincian Transaksi</h2>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50/50 text-xs text-gray-400 uppercase tracking-wider border-b border-gray-100">
                                    <th class="p-4 font-bold">Tanggal</th>
                                    <th class="p-4 font-bold">Order ID</th>
                                    <th class="p-4 font-bold">Pelanggan</th>
                                    <th class="p-4 font-bold text-right">Total Transaksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($recentTransactions as $order)
                                    <tr class="hover:bg-gray-50/30 transition-colors">
                                        <td class="p-4">
                                            <p class="font-bold text-gray-900 text-sm">{{ $order->created_at->format('d M Y') }}</p>
                                            <p class="text-[10px] text-gray-400 mt-0.5">{{ $order->created_at->format('H:i') }}</p>
                                        </td>
                                        <td class="p-4">
                                            <span class="bg-amber-50 text-amber-700 font-black text-xs px-2 py-1 rounded-md border border-amber-100">
                                                #ORD-{{ $order->id }}
                                            </span>
                                        </td>
                                        <td class="p-4 text-sm font-semibold text-gray-700">
                                            {{ $order->recipient_name }}
                                        </td>
                                        <td class="p-4 text-right">
                                            <p class="font-black text-gray-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="p-10 text-center">
                                            <p class="text-gray-400 text-sm font-medium italic">Tidak ada transaksi selesai pada periode ini.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($recentTransactions->hasPages())
                        <div class="p-4 border-t border-gray-100">
                            {{ $recentTransactions->links() }}
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="space-y-6">
                
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        </div>
                        <h2 class="text-lg font-bold text-gray-900">5 Produk Paling Laris</h2>
                    </div>
                    
                    <div class="space-y-3">
                        @forelse($topProducts as $index => $product)
                            <div class="flex items-center gap-3 p-3 rounded-2xl hover:bg-gray-50 transition-colors border border-transparent hover:border-gray-100">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center font-black text-sm flex-shrink-0
                                    {{ $index == 0 ? 'bg-amber-100 text-amber-700' : ($index == 1 ? 'bg-gray-100 text-gray-600' : ($index == 2 ? 'bg-orange-100 text-orange-800' : 'bg-gray-50 text-gray-400')) }}">
                                    {{ $index + 1 }}
                                </div>
                                
                                <div class="flex-grow min-w-0">
                                    <p class="font-bold text-gray-900 text-sm truncate">{{ $product->product_name }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</p>
                                </div>
                                
                                <div class="text-right flex-shrink-0">
                                    <span class="bg-green-50 text-green-700 border border-green-200 px-2 py-1 rounded-lg text-xs font-black">
                                        {{ $product->total_sold }} Terjual
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-6">
                                <p class="text-gray-400 text-sm font-medium italic">Belum ada barang terjual di bulan ini.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center text-xl">
                            👑
                        </div>
                        <h2 class="text-lg font-bold text-gray-900">Top 5 Pelanggan Sultan</h2>
                    </div>
                    
                    <div class="space-y-3">
                        @forelse($topCustomers as $index => $customer)
                            <div class="flex items-center gap-3 p-3 rounded-2xl hover:bg-gray-50 transition-colors border border-transparent hover:border-gray-100">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center font-black text-sm flex-shrink-0 bg-gray-100 text-gray-600">
                                    {{ substr($customer->user->name ?? '?', 0, 1) }}
                                </div>
                                
                                <div class="flex-grow min-w-0">
                                    <p class="font-bold text-gray-900 text-sm truncate">{{ $customer->user->name ?? 'Tamu' }}</p>
                                    <div class="flex items-center gap-1 mt-0.5">
                                        <span class="text-[9px] uppercase tracking-wider font-bold text-white px-1.5 py-0.5 rounded {{ ($customer->user->membership_tier ?? '') == 'gold' ? 'bg-yellow-500' : (($customer->user->membership_tier ?? '') == 'silver' ? 'bg-gray-400' : 'bg-amber-700') }}">
                                            {{ $customer->user->membership_tier ?? 'Bronze' }}
                                        </span>
                                        <p class="text-[10px] text-gray-500 font-medium">{{ $customer->total_orders }} Order</p>
                                    </div>
                                </div>
                                
                                <div class="text-right flex-shrink-0">
                                    <p class="text-sm font-black text-amber-600">Rp {{ number_format($customer->total_spent, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-6">
                                <p class="text-gray-400 text-sm font-medium italic">Belum ada pelanggan bulan ini.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-admin-layout>