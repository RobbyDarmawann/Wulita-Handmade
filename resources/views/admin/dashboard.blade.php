<x-admin-layout>
    <x-slot name="title">Dashboard Admin</x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-8">
        
        <div>
            <h1 class="text-3xl font-black text-gray-900">Ikhtisar Toko Wulita</h1>
            <p class="text-gray-500 mt-1">Selamat datang kembali! Ini performa penjualan hari ini.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-green-50 rounded-full z-0 transition-transform group-hover:scale-110"></div>
                <div class="relative z-10">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Total Pendapatan</p>
                    <h3 class="text-3xl font-black text-gray-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full z-0 transition-transform group-hover:scale-110"></div>
                <div class="relative z-10">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Total Pesanan</p>
                    <h3 class="text-3xl font-black text-gray-900">{{ number_format($totalOrders, 0, ',', '.') }} <span class="text-sm font-medium text-gray-400">Order</span></h3>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 border border-amber-200 shadow-sm relative overflow-hidden bg-amber-50/30 group hover:bg-amber-50 transition-all">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-amber-100 rounded-full z-0 transition-transform group-hover:scale-110"></div>
                <div class="relative z-10 flex flex-col h-full justify-between">
                    <p class="text-xs font-bold text-amber-700 uppercase tracking-widest mb-1">Perlu Verifikasi / Proses</p>
                    <div class="flex items-end justify-between mt-1">
                        <h3 class="text-3xl font-black text-amber-900 animate-pulse">{{ $pendingVerifications }}</h3>
                        @if($pendingVerifications > 0)
                            <a href="{{ route('admin.orders.index') }}" class="text-[10px] font-black uppercase bg-amber-900 text-white px-3 py-1.5 rounded-lg hover:bg-amber-800 transition-colors shadow-md">Cek Antrean</a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-purple-50 rounded-full z-0 transition-transform group-hover:scale-110"></div>
                <div class="relative z-10">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Pelanggan Aktif</p>
                    <h3 class="text-3xl font-black text-gray-900">{{ number_format($totalCustomers, 0, ',', '.') }} <span class="text-sm font-medium text-gray-400">User</span></h3>
                </div>
            </div>
            
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-gray-100 flex flex-col">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg">Tren Pendapatan</h3>
                        <p class="text-xs text-gray-500 mt-1">Grafik omzet bersih 7 hari terakhir</p>
                    </div>
                    <a href="{{ route('admin.reports.index') }}" class="text-xs font-bold text-amber-600 hover:text-amber-800 bg-amber-50 px-3 py-1.5 rounded-lg transition-colors">Lihat Laporan</a>
                </div>
                
                <div class="relative h-72 md:h-full min-h-[300px] w-full">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <div class="lg:col-span-1 flex flex-col gap-6">
                
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center mb-5">
                        <h3 class="font-bold text-gray-900 text-base">Order Terbaru</h3>
                        <a href="{{ route('admin.orders.index') }}" class="text-[10px] font-black uppercase text-gray-400 hover:text-amber-600">Semua</a>
                    </div>

                    <div class="space-y-3">
                        @forelse($recentOrders as $order)
                            <div class="flex items-center justify-between p-2 hover:bg-gray-50 rounded-2xl transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center font-bold text-gray-500 text-xs flex-shrink-0">
                                        {{ substr($order->recipient_name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-900 text-xs line-clamp-1">{{ $order->recipient_name }}</p>
                                        <p class="text-[9px] font-black {{ $order->status == 'menunggu pembayaran' ? 'text-red-500' : 'text-amber-600' }} uppercase tracking-wider">{{ str_replace('_', ' ', $order->status) }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-amber-900 text-xs">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-xs text-gray-400 italic py-4">Belum ada pesanan masuk.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-red-50/40 p-6 rounded-3xl shadow-sm border border-red-100 flex-1 flex flex-col">
                    <div class="flex justify-between items-center mb-5">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-red-500 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <h3 class="font-bold text-red-900 text-base">Stok Menipis!</h3>
                        </div>
                        <a href="{{ route('admin.products.index') }}" class="text-[10px] font-black uppercase text-red-600 hover:text-red-800 bg-red-100 px-2 py-1 rounded-md transition-colors">Restock</a>
                    </div>

                    <div class="space-y-3">
                        @forelse($lowStockItems as $item)
                            @if($item->variants->count() > 0)
                                @foreach($item->variants as $variant)
                                    @if($variant->stock < 5)
                                        <div class="flex items-center justify-between p-3 bg-white rounded-2xl border border-red-100 shadow-sm">
                                            <div>
                                                <p class="font-bold text-gray-900 text-xs line-clamp-1">{{ $item->name }}</p>
                                                <p class="text-[9px] font-black text-red-500 uppercase tracking-widest mt-0.5">Varian: {{ $variant->name }}</p>
                                            </div>
                                            <div class="text-right bg-red-50 px-3 py-1 rounded-xl border border-red-100">
                                                <p class="text-[9px] text-red-400 font-bold uppercase tracking-wider">Sisa</p>
                                                <p class="font-black text-red-600">{{ $variant->stock }}</p>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @else
                                @if($item->stock < 5)
                                    <div class="flex items-center justify-between p-3 bg-white rounded-2xl border border-red-100 shadow-sm">
                                        <div>
                                            <p class="font-bold text-gray-900 text-xs line-clamp-1">{{ $item->name }}</p>
                                            <p class="text-[9px] font-black text-red-500 uppercase tracking-widest mt-0.5">Tanpa Varian</p>
                                        </div>
                                        <div class="text-right bg-red-50 px-3 py-1 rounded-xl border border-red-100">
                                            <p class="text-[9px] text-red-400 font-bold uppercase tracking-wider">Sisa</p>
                                            <p class="font-black text-red-600">{{ $item->stock }}</p>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        @empty
                            <div class="flex flex-col items-center justify-center py-6 h-full">
                                <div class="w-12 h-12 bg-green-100 text-green-500 rounded-full flex items-center justify-center mb-2 shadow-sm border border-green-200">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <p class="text-sm text-green-700 font-bold">Semua Stok Aman</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('revenueChart').getContext('2d');
            const chartDates = @json($chartDates);
            const chartData = @json($chartData);

            let gradient = ctx.createLinearGradient(0, 0, 0, 300);
            gradient.addColorStop(0, 'rgba(217, 119, 6, 0.5)'); 
            gradient.addColorStop(1, 'rgba(217, 119, 6, 0.0)'); 

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartDates,
                    datasets: [{
                        label: 'Omzet',
                        data: chartData,
                        borderColor: '#D97706',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        pointBackgroundColor: '#FFFFFF',
                        pointBorderColor: '#D97706',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1F2937',
                            padding: 12,
                            titleFont: { size: 13, family: "'Poppins', sans-serif" },
                            bodyFont: { size: 14, weight: 'bold', family: "'Poppins', sans-serif" },
                            callbacks: {
                                label: function(context) {
                                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#F3F4F6', drawBorder: false },
                            ticks: {
                                font: { family: "'Poppins', sans-serif", size: 11 },
                                color: '#9CA3AF',
                                callback: function(value) {
                                    if(value >= 1000000) return 'Rp ' + (value/1000000) + ' Jt';
                                    if(value >= 1000) return 'Rp ' + (value/1000) + 'k';
                                    return 'Rp ' + value;
                                }
                            }
                        },
                        x: {
                            grid: { display: false, drawBorder: false },
                            ticks: {
                                font: { family: "'Poppins', sans-serif", size: 11 },
                                color: '#9CA3AF'
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-admin-layout>