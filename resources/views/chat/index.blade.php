<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Admin - Wulita Handmade</title>
    @vite(['resources/css/app.css'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#FAFAFA] text-gray-800 antialiased min-h-screen flex flex-col bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]">
    
    <x-navbar />

    <main class="flex-grow flex items-center justify-center p-4">
        
        <div class="w-full max-w-md bg-white rounded-3xl border border-gray-200 shadow-xl overflow-hidden flex flex-col h-[600px] relative">
            
            <div class="bg-amber-900 px-5 py-4 flex items-center gap-3 z-10">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center p-1 shadow-sm">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-contain rounded-full">
                </div>
                <div>
                    <h2 class="text-white font-bold text-base leading-none">Admin Wulita</h2>
                    <p class="text-amber-200 text-[10px] mt-1 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span> Online
                    </p>
                </div>
            </div>

            @if($product)
                <div class="bg-amber-50 border-b border-amber-100 p-3 flex justify-between items-center z-10 shadow-sm">
                    <div class="flex items-center gap-3">
                        <img src="{{ Storage::url($product->image) }}" class="w-10 h-10 rounded-lg object-cover border border-amber-200">
                        <div>
                            <p class="text-[10px] text-amber-600 font-bold uppercase mb-0.5 tracking-wider">Tanya Produk:</p>
                            <p class="text-xs font-bold text-gray-900 line-clamp-1">{{ $product->name }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="flex-grow overflow-y-auto p-5 space-y-4 bg-gray-50/50" x-data x-init="$el.scrollTop = $el.scrollHeight">
                
                <div class="flex justify-start">
                    <div class="bg-white border border-gray-100 shadow-sm px-4 py-2.5 rounded-2xl rounded-tl-none max-w-[85%]">
                        <p class="text-xs font-medium">Halo Kak! Ada yang bisa kami bantu? 😊</p>
                    </div>
                </div>

                @foreach($messages as $msg)
                    <div class="flex {{ $msg->is_from_admin ? 'justify-start' : 'justify-end' }}">
                        <div class="{{ $msg->is_from_admin ? 'bg-white border border-gray-100 text-gray-800' : 'bg-amber-900 text-white' }} p-4 rounded-2xl max-w-[80%] shadow-sm">
                            
                            @if($msg->product)
                                <a href="{{ route('product.show', $msg->product->slug) }}" class="block mb-3 bg-white/90 p-2 rounded-xl border border-gray-200 hover:bg-gray-50 transition-colors group">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ Storage::url($msg->product->image) }}" class="w-12 h-12 object-cover rounded-lg border border-gray-100">
                                        <div class="text-left">
                                            <h4 class="text-xs font-bold text-gray-900 line-clamp-1 group-hover:text-amber-700 transition">{{ $msg->product->name }}</h4>
                                            <p class="text-[10px] text-amber-600 font-bold mt-0.5">Lihat Produk &rarr;</p>
                                        </div>
                                    </div>
                                </a>
                            @endif

                            <p class="text-sm leading-relaxed">{{ $msg->message }}</p>
                            <p class="text-[10px] mt-1.5 opacity-70 {{ $msg->is_from_admin ? 'text-left' : 'text-right' }}">
                                {{ $msg->created_at->format('H:i') }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-white p-4 border-t border-gray-100 z-20">
                
                @if($product)
                    <div class="mb-3 bg-amber-50 p-2.5 rounded-xl border border-amber-200 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <img src="{{ Storage::url($product->image) }}" class="w-9 h-9 object-cover rounded-md border border-amber-100">
                            <div>
                                <p class="text-[9px] font-black text-amber-800 uppercase tracking-widest">Akan ditanyakan:</p>
                                <h4 class="text-xs font-bold text-gray-900 line-clamp-1">{{ $product->name }}</h4>
                            </div>
                        </div>
                        <a href="{{ route('chat.index') }}" class="p-1.5 text-amber-700 hover:text-red-600 hover:bg-red-50 rounded-full transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    </div>
                @endif

                <form action="{{ route('chat.store') }}" method="POST" class="flex gap-2 items-end">
                    @csrf
                    
                    @if($product)
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                    @endif

                    <textarea name="message" required rows="1"
                              placeholder="Ketik pesan..."
                              class="flex-grow rounded-3xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-amber-500 focus:border-amber-500 px-5 py-3 text-sm resize-none outline-none transition-all"
                              oninput="this.style.height = ''; this.style.height = Math.min(this.scrollHeight, 120) + 'px'"
                    >{{ $draftPesan ?? '' }}</textarea>

                    <button type="submit" class="bg-amber-900 text-white rounded-full aspect-square w-11 h-11 flex items-center justify-center hover:bg-amber-800 transition-colors shadow-md active:scale-95 flex-shrink-0 mb-0.5">
                        <svg class="w-5 h-5 ml-1" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/></svg>
                    </button>
                </form>

            </div>
            
        </div>
    </main>
</body>
</html>