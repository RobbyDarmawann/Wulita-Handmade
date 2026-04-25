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
                            @for($y = \Carbon\Carbon::now()->year; $y >= 2024; $y--)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    
                    <button type="submit" class="bg-amber-900 text-white px-6 py-2.5 rounded-xl font-bold shadow-md shadow-amber-900/10 hover:bg-amber-800 hover:shadow-lg transition-all border border-transparent">
                        Terapkan
                    </button>
                    
                    <a href="{{ route('admin.reports.export', ['month' => $month, 'year' => $year]) }}" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2.5 rounded-xl font-bold shadow-md shadow-green-600/20 transition-all flex items-center gap-2 border border-transparent">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Export Excel
                    </a>
                </form>
            </div>
        </div>

        @php
            // Mendapatkan nama bulan untuk ditampilkan di kartu
            $namaBulan = \Carbon\Carbon::create()->month($month)->translatedFormat('F');
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-14 h-14 bg-amber-100 text-amber-700 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Pemasukan ({{ $namaBulan }})</p>
                    <h3 class="text-2xl font-black text-gray-900">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-14 h-14 bg-blue-100 text-blue-700 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Transaksi Berhasil</p>
                    <h3 class="text-2xl font-black text-gray-900">{{ number_format($totalTransactions) }} <span class="text-sm text-gray-500 font-medium">Pesanan</span></h3>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-14 h-14 bg-purple-100 text-purple-700 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Barang Terjual</p>
                    <h3 class="text-2xl font-black text-gray-900">{{ number_format($totalProductsSold) }} <span class="text-sm text-gray-500 font-medium">Item</span></h3>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                    <h2 class="font-bold text-gray-800 text-lg">Riwayat Transaksi: {{ $namaBulan }} {{ $year }}</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-wider">ID / Tanggal</th>
                                <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-wider">Pelanggan</th>
                                <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-wider text-right">Pemasukan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($recentTransactions as $trx)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="py-4 px-6">
                                        <p class="font-bold text-gray-900 text-sm">#ORD-{{ $trx->id }}</p>
                                        <p class="text-xs text-gray-500 mt-1">{{ $trx->created_at->format('d M Y, H:i') }}</p>
                                    </td>
                                    <td class="py-4 px-6">
                                        <p class="font-bold text-gray-800 text-sm">{{ $trx->recipient_name }}</p>
                                        <p class="text-xs text-gray-500 mt-1 truncate max-w-[200px]">{{ $trx->items->count() }} macam barang</p>
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <p class="font-black text-amber-900 text-sm">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</p>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <p class="text-gray-500 font-bold">Belum ada transaksi</p>
                                        <p class="text-gray-400 text-xs mt-1">Tidak ada penjualan yang selesai di bulan {{ $namaBulan }} {{ $year }}.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($recentTransactions->hasPages())
                    <div class="p-4 border-t border-gray-50">
                        {{ $recentTransactions->appends(['month' => $month, 'year' => $year])->links() }}
                    </div>
                @endif
            </div>

            <div class="lg:col-span-1 bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden h-fit">
                <div class="p-6 border-b border-gray-50">
                    <h2 class="font-bold text-gray-800 text-lg">Top 5 Terlaris</h2>
                    <p class="text-xs text-gray-400 mt-1">Bulan {{ $namaBulan }} {{ $year }}</p>
                </div>
                <div class="p-6 space-y-5">
                    @forelse($topProducts as $index => $product)
                        <div class="flex items-center gap-4">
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

        </div>
    </div>
</x-admin-layout>