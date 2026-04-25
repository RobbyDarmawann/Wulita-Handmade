<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Wulita Handmade</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAFAFA] text-gray-800 antialiased min-h-screen flex flex-col">
    
    <x-navbar />

    <main class="flex-grow">
        <section class="bg-amber-950 py-20 text-center relative overflow-hidden">
            <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
            <div class="max-w-4xl mx-auto px-4 relative z-10">
                <h1 class="text-4xl md:text-5xl font-black text-white mb-6">Cerita di Balik <span class="text-amber-500">Wulita</span></h1>
                <p class="text-amber-100 text-lg leading-relaxed">
                    Dedikasi kami dalam melestarikan kerajinan tangan autentik dengan sentuhan modern untuk setiap sudut hunian Anda.
                </p>
            </div>
        </section>

        <section class="max-w-6xl mx-auto px-4 py-20">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
                <div class="relative">
                    <div class="aspect-square bg-amber-100 rounded-[3rem] overflow-hidden shadow-2xl rotate-3">
                        <img src="images/logo.png" 
                             class="w-full h-full object-cover -rotate-3 scale-110 hover:rotate-0 transition-transform duration-700">
                    </div>
                    <div class="absolute -bottom-6 -right-6 bg-white p-6 rounded-3xl shadow-xl hidden lg:block border border-gray-100">
                        <p class="text-amber-900 font-black text-2xl">100%</p>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Handmade</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="inline-block px-4 py-1.5 bg-amber-100 text-amber-800 rounded-full text-xs font-black uppercase tracking-widest">
                        Visi & Misi
                    </div>
                    <h2 class="text-3xl font-black text-gray-900 leading-tight">Membangun Keindahan Dari <br><span class="text-amber-700">Tangan Terampil</span></h2>
                    
                    <div class="text-gray-600 space-y-4 leading-relaxed">
                        <p>
                            Wulita Handmade bermula dari sebuah garasi kecil dengan mimpi besar untuk memperkenalkan keindahan kerajinan tangan lokal ke dunia yang lebih luas. Setiap anyaman, setiap jahitan, dan setiap detail yang kami buat adalah bentuk penghargaan kami terhadap seni tradisional.
                        </p>
                        <p>
                            Kami percaya bahwa barang buatan tangan memiliki "jiwa" yang tidak bisa digantikan oleh mesin pabrikan. Itulah mengapa kami selalu memastikan kualitas material terbaik dan proses pengerjaan yang teliti untuk setiap pelanggan kami.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-6 pt-6 border-t border-gray-100">
                        <div>
                            <h4 class="font-black text-gray-900">Bahan Alami</h4>
                            <p class="text-sm text-gray-500 mt-1">Menggunakan material pilihan dari alam.</p>
                        </div>
                        <div>
                            <h4 class="font-black text-gray-900">Kustomisasi</h4>
                            <p class="text-sm text-gray-500 mt-1">Pesanan bisa disesuaikan dengan keinginan Anda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white py-20 border-t border-gray-100">
            <div class="max-w-5xl mx-auto px-4 text-center">
                <h3 class="text-2xl font-black text-gray-900 mb-8 tracking-tight">Kunjungi Workshop Kami</h3>
                
                <div class="rounded-[2.5rem] overflow-hidden shadow-2xl border-8 border-white group relative">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.6244482347015!2d123.02811287581926!3d0.5648335635943574!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x32792b64180a81c3%3A0x2d3b06986540c52c!2sWulita%20Handmade!5e0!3m2!1sid!2sid!4v1776013597208!5m2!1sid!2sid" 
                        width="100%" 
                        height="450" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        class="grayscale hover:grayscale-0 transition-all duration-700">
                    </iframe>
                </div>

                <div class="mt-8 flex flex-col items-center gap-2">
                    <div class="flex items-center gap-2 text-amber-900">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span class="font-bold text-lg">Workshop Wulita Handmade</span>
                    </div>
                    <p class="text-gray-500">Jl. Beringin, Kel. Tuladenggi, Kec. Dungingi, Gorontalo, Indonesia</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-white border-t border-gray-100 py-10">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-sm text-gray-400 font-medium tracking-wide uppercase">
                © 2026 Wulita Handmade. Crafting with Love.
            </p>
        </div>
    </footer>
</body>
</html>