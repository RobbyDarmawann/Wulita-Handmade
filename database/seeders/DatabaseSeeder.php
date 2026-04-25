<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use Carbon\Carbon;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        
        User::create([
            'name' => 'Admin Wulita',
            'email' => 'wulita@gmail.com',
            'password' => Hash::make('password123'), 
            'role' => 'admin', 
            'phone_number' => '08123456789',
            'address' => 'Jl. Pusat Wulita No. 1, Gorontalo', 
        ]);

        $asep = User::create([
            'name' => 'Asep',
            'email' => 'asep@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'phone_number' => '08987654321',
            'address' => 'Jl. Pelanggan Setia No. 99, Gorontalo', 
        ]);

        $customers = [$asep];
        for ($i = 0; $i < 9; $i++) {
            $customers[] = User::create([
                'name' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'phone_number' => $faker->phoneNumber,
                'address' => $faker->address,
            ]);
        }

        $this->command->info('2. Membuat Kategori Produk...');
        
        $kategoriData = [
            ['name' => 'Gelang', 'slug' => 'gelang'],
            ['name' => 'Jam Tangan', 'slug' => 'jam-tangan'],
            ['name' => 'Kalung', 'slug' => 'kalung'],
        ];
        
        $categoryModels = [];
        foreach ($kategoriData as $cat) {
            $categoryModels[] = Category::create($cat);
        }

        $this->command->info('3. Memproduksi Kerajinan Tangan (Produk & Varian)...');

        $products = [];
        $warna = ['Merah', 'Biru', 'Hitam', 'Pink', 'Putih', 'Cokelat'];

        for ($i = 1; $i <= 20; $i++) {
            $isPromo = $faker->boolean(20); 
            
            $product = Product::create([
                'category_id' => $faker->randomElement($categoryModels)->id,
                'name' => $faker->randomElement(['Gelang', 'Kalung', 'Jam Tangan']) . ' Estetik ' . $faker->word() . ' ' . $i,
                'slug' => Str::slug('Kerajinan ' . $faker->word() . ' ' . $i . '-' . Str::random(4)),
                'description' => $faker->paragraph(2),
                'price' => $faker->randomElement([15000, 25000, 35000, 50000, 75000, 120000]),
                'is_promo' => $isPromo,
            ]);

            $products[] = $product;

            $jmlVarian = $faker->numberBetween(2, 4);
            $warnaAcak = $faker->randomElements($warna, $jmlVarian);
            
            foreach ($warnaAcak as $w) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'name' => $w,
                    'price' => $product->price + $faker->randomElement([0, 5000]),
                    'stock' => $faker->boolean(15) ? $faker->numberBetween(0, 4) : $faker->numberBetween(10, 50),
                ]);
            }
        }

        $this->command->info('4. Menciptakan 60 Transaksi Harian untuk Grafik Chart.js...');

        $statuses = ['menunggu pembayaran', 'dibayar', 'dikemas', 'sedang_dikirim', 'siap_diambil', 'pesanan selesai'];
        $completedOrders = []; 

        for ($i = 1; $i <= 60; $i++) {
            $randomDaysAgo = $faker->numberBetween(0, 7);
            $orderDate = Carbon::now()->subDays($randomDaysAgo)->subHours($faker->numberBetween(1, 12));
            
            $customer = $faker->randomElement($customers);
            
            $opsiPengiriman = $faker->randomElement(['diambil', 'diantar']);
            $ongkosKirim = ($opsiPengiriman == 'diantar') ? 15000 : 0;
            
            $order = Order::create([
                'user_id' => $customer->id,
                'recipient_name' => $customer->name,
                'phone_number' => $customer->phone_number ?? '081234567890', 
                'shipping_address' => $customer->address ?? 'Gorontalo', 
                'delivery_option' => $opsiPengiriman,
                'shipping_cost' => $ongkosKirim,
                'status' => $faker->randomElement($statuses),
                'total_price' => 0, 
                'points_earned' => 0, 
                'points_used' => 0, 
                'created_at' => $orderDate,
                'updated_at' => $orderDate,
            ]);

            $totalHargaBarang = 0;
            $jumlahBarangBeli = $faker->numberBetween(1, 3);
            $produkDibeli = $faker->randomElements($products, $jumlahBarangBeli);

            foreach ($produkDibeli as $prod) {
                $qty = $faker->numberBetween(1, 3);
                
                $randomVariant = $prod->variants->random();
                $variantName = $randomVariant->name;
                $hargaItem = $randomVariant->price > 0 ? $randomVariant->price : $prod->price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $prod->id,
                    'product_name' => $prod->name,
                    'variant_name' => $variantName,
                    'price' => $hargaItem,
                    'quantity' => $qty,
                ]);

                $totalHargaBarang += ($hargaItem * $qty);
            }

            $totalTagihanFinal = $totalHargaBarang + $ongkosKirim;
            
            $order->update([
                'total_price' => $totalTagihanFinal,
                'points_earned' => floor($totalTagihanFinal / 1000) 
            ]);

            if ($order->status == 'pesanan selesai' || $order->status == 'selesai') {
                $completedOrders[] = $order;
            }
        }

        $this->command->info('5. Memasukkan Ulasan dari Pelanggan...');

        foreach ($completedOrders as $order) {
            if ($faker->boolean(70)) {
                $itemToReview = $order->items->first(); 
                $rating = $faker->randomElement([4, 5, 5, 5]); 

                Review::create([
                    'order_id' => $order->id, 
                    'user_id' => $order->user_id,
                    'product_id' => $itemToReview->product_id,
                    'rating' => $rating,
                    'comment' => $faker->randomElement([
                        'Barangnya bagus banget kak, sesuai ekspektasi!',
                        'Packaging rapi dan aman. Suka banget sama kerajinannya.',
                        'Warnanya lucu, kualitasnya juara. Next order lagi.',
                        'Sangat puas! Bakal jadi langganan Wulita.',
                        'Adminnya ramah, barangnya estetik parah.'
                    ]),
                    'admin_reply' => $faker->boolean(40) ? 'Terima kasih banyak kak atas ulasan positifnya! Ditunggu pesanan selanjutnya ya ❤️' : null,
                    'created_at' => Carbon::parse($order->created_at)->addDays(1),
                ]);
            }
        }

        $this->command->info('Selesai! Database Wulita Handmade sudah penuh terisi.');
        $this->command->info('LOGIN ADMIN : wulita@gmail.com / password123');
        $this->command->info('LOGIN USER  : asep@gmail.com / password123');
    }
}