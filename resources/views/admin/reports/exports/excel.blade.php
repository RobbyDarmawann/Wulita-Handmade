<table>
    <tr>
        <th colspan="5" style="font-size: 16px; font-weight: bold; text-align: center; height: 30px;">
            LAPORAN PENJUALAN WULITA HANDMADE
        </th>
    </tr>
    <tr>
        <td colspan="5" style="text-align: center; color: #6b7280; font-style: italic;">
            Dicetak pada: {{ \Carbon\Carbon::now()->format('d M Y, H:i') }}
        </td>
    </tr>
    <tr><td colspan="5"></td></tr> <tr>
        <th colspan="2" style="background-color: #f59e0b; color: #ffffff; font-weight: bold; border: 1px solid #000000; text-align: center;">
            RINGKASAN PERFORMA
        </th>
        <th colspan="3"></th>
    </tr>
    <tr>
        <td style="border: 1px solid #000000; font-weight: bold;">Total Pemasukan:</td>
        <td style="border: 1px solid #000000; font-weight: bold; text-align: right;">
            Rp {{ number_format($totalIncome, 0, ',', '.') }}
        </td>
        <td colspan="3"></td>
    </tr>
    <tr>
        <td style="border: 1px solid #000000; font-weight: bold;">Total Transaksi:</td>
        <td style="border: 1px solid #000000; font-weight: bold; text-align: right;">
            {{ $totalTransactions }} Pesanan
        </td>
        <td colspan="3"></td>
    </tr>
    <tr><td colspan="5"></td></tr> <tr>
        <th colspan="3" style="background-color: #10b981; color: #ffffff; font-weight: bold; border: 1px solid #000000; text-align: center;">
            TOP 5 PRODUK TERLARIS
        </th>
        <th colspan="2"></th>
    </tr>
    <tr>
        <th style="background-color: #e5e7eb; font-weight: bold; border: 1px solid #000000; text-align: center;">Peringkat</th>
        <th style="background-color: #e5e7eb; font-weight: bold; border: 1px solid #000000;">Nama Produk</th>
        <th style="background-color: #e5e7eb; font-weight: bold; border: 1px solid #000000; text-align: center;">Jumlah Terjual</th>
        <th colspan="2"></th>
    </tr>
    @forelse($topProducts as $index => $product)
    <tr>
        <td style="border: 1px solid #000000; text-align: center; font-weight: bold;">#{{ $index + 1 }}</td>
        <td style="border: 1px solid #000000;">{{ $product->product_name }}</td>
        <td style="border: 1px solid #000000; text-align: center;">{{ $product->total_sold }} item</td>
        <td colspan="2"></td>
    </tr>
    @empty
    <tr>
        <td colspan="3" style="border: 1px solid #000000; text-align: center; font-style: italic;">Belum ada data.</td>
        <td colspan="2"></td>
    </tr>
    @endforelse
    <tr><td colspan="5"></td></tr> <tr>
        <th colspan="5" style="background-color: #3b82f6; color: #ffffff; font-weight: bold; border: 1px solid #000000; text-align: center;">
            DETAIL RIWAYAT TRANSAKSI (SELESAI)
        </th>
    </tr>
    <tr>
        <th style="background-color: #e5e7eb; font-weight: bold; border: 1px solid #000000; text-align: center; width: 15px;">ID Pesanan</th>
        <th style="background-color: #e5e7eb; font-weight: bold; border: 1px solid #000000; text-align: center; width: 20px;">Tanggal</th>
        <th style="background-color: #e5e7eb; font-weight: bold; border: 1px solid #000000; width: 25px;">Pelanggan (Penerima)</th>
        <th style="background-color: #e5e7eb; font-weight: bold; border: 1px solid #000000; width: 40px;">Rincian Barang</th>
        <th style="background-color: #e5e7eb; font-weight: bold; border: 1px solid #000000; text-align: right; width: 20px;">Pemasukan</th>
    </tr>
    
    @forelse($orders as $order)
    <tr>
        <td style="border: 1px solid #000000; text-align: center;">#ORD-{{ $order->id }}</td>
        <td style="border: 1px solid #000000; text-align: center;">{{ $order->created_at->format('d/m/Y H:i') }}</td>
        <td style="border: 1px solid #000000;">
            {{ $order->recipient_name }}
            <br>
            <small style="color: #6b7280;">({{ strtoupper($order->delivery_option) }})</small>
        </td>
        <td style="border: 1px solid #000000;">
            {{ $order->items->map(function($i) { return $i->quantity . 'x ' . $i->product_name; })->implode(', ') }}
        </td>
        <td style="border: 1px solid #000000; text-align: right;" data-format="Rp #,##0_-">
            Rp {{ number_format($order->total_price, 0, ',', '.') }}
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="5" style="border: 1px solid #000000; text-align: center; font-style: italic;">Belum ada transaksi selesai.</td>
    </tr>
    @endforelse
</table>