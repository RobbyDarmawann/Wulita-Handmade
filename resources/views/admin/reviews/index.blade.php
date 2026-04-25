<x-admin-layout>
    <div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-black text-gray-900">Manajemen Ulasan</h1>
            <p class="text-gray-500 mt-1">Lihat dan balas masukan dari pelanggan setia Wulita Handmade.</p>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-xs text-gray-400 uppercase tracking-wider border-b border-gray-100 bg-gray-50/50">
                            <th class="p-5 font-bold w-1/4">Info & Pesanan</th>
                            <th class="p-5 font-bold w-1/3">Rating & Komentar</th>
                            <th class="p-5 font-bold text-center">Foto</th>
                            <th class="p-5 font-bold w-1/4">Tanggapan Anda</th>
                            <th class="p-5 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($reviews as $review)
                            <tr class="align-top hover:bg-gray-50/30 transition-colors group">
                                <td class="p-5">
                                    <a href="{{ route('product.show', $review->product->slug) }}" target="_blank" class="font-bold text-gray-900 leading-tight hover:text-amber-600 transition-colors line-clamp-2 mb-3">
                                        {{ $review->product->name }}
                                    </a>
                                    
                                    @if($review->order_id)
                                    <div class="bg-gray-50 p-2.5 rounded-xl border border-gray-200 shadow-sm mb-3">
                                        <div class="flex justify-between items-center text-[10px] uppercase tracking-wider">
                                            <span class="font-bold text-gray-400">Order ID:</span>
                                            <a href="{{ route('admin.orders.show', $review->order_id) }}" class="font-black text-amber-600 hover:text-amber-800 hover:underline">
                                                #{{ $review->order_id }}
                                            </a>
                                        </div>
                                        
                                        @php
                                            $orderItem = \App\Models\OrderItem::where('order_id', $review->order_id)
                                                                            ->where('product_id', $review->product_id)
                                                                            ->first();
                                        @endphp
                                        
                                        @if($orderItem && $orderItem->variant_name)
                                        <div class="flex justify-between items-center text-[10px] border-t border-gray-200 pt-1.5 mt-1.5 uppercase tracking-wider">
                                            <span class="font-bold text-gray-400">Varian:</span>
                                            <span class="font-black text-gray-700 bg-white px-1.5 py-0.5 rounded border border-gray-100">{{ $orderItem->variant_name }}</span>
                                        </div>
                                        @endif
                                    </div>
                                    @endif

                                    <div class="flex items-center gap-2 mt-auto">
                                        <div class="w-6 h-6 rounded-full bg-amber-100 text-amber-800 flex items-center justify-center text-[10px] font-bold flex-shrink-0">
                                            {{ substr($review->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="text-xs text-amber-900 font-bold leading-none">{{ $review->user->name }}</p>
                                            <p class="text-[9px] text-gray-400 font-medium mt-0.5">{{ $review->created_at->format('d M Y, H:i') }}</p>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="p-5">
                                    <div class="flex text-amber-400 mb-2">
                                        @for($i=1; $i<=5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= $review->rating ? 'fill-current' : 'text-gray-200' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                    <p class="text-sm text-gray-700 leading-relaxed font-medium">"{{ $review->comment ?? 'Tidak ada komentar' }}"</p>
                                </td>
                                
                                <td class="p-5 text-center">
                                    @if($review->image)
                                        <a href="{{ Storage::url($review->image) }}" target="_blank" class="inline-block relative">
                                            <img src="{{ Storage::url($review->image) }}" class="w-16 h-16 object-cover rounded-xl border border-gray-200 shadow-sm hover:scale-105 transition-transform">
                                        </a>
                                    @else
                                        <div class="w-16 h-16 bg-gray-50 border border-dashed border-gray-200 rounded-xl flex items-center justify-center mx-auto text-gray-300">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                    @endif
                                </td>
                                
                                <td class="p-5">
                                    @if($review->admin_reply)
                                        <div class="bg-amber-50 p-4 rounded-2xl border border-amber-100 shadow-sm">
                                            <p class="text-[9px] font-black text-amber-900 uppercase tracking-widest mb-2 flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                Sudah Dibalas
                                            </p>
                                            <p class="text-xs text-amber-800 leading-relaxed font-medium">"{{ $review->admin_reply }}"</p>
                                        </div>
                                    @else
                                        <form action="{{ route('admin.reviews.update', $review->id) }}" method="POST" class="flex flex-col gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <textarea 
                                                name="admin_reply" 
                                                rows="2" 
                                                placeholder="Tulis balasan terima kasih..." 
                                                class="w-full text-xs rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all p-3 leading-relaxed outline-none resize-none"
                                            ></textarea>
                                            <button type="submit" class="bg-amber-900 text-white text-[10px] font-black uppercase tracking-widest py-2 px-4 rounded-lg hover:bg-amber-800 self-end shadow-md active:scale-95 transition-all">
                                                Kirim
                                            </button>
                                        </form>
                                    @endif
                                </td>
                                
                                <td class="p-5 text-right">
                                    <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-400 hover:text-red-600 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition-colors opacity-0 group-hover:opacity-100" title="Hapus Ulasan">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-16 text-center">
                                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-100">
                                        <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                    </div>
                                    <p class="text-gray-900 font-bold text-lg mb-1">Belum Ada Ulasan</p>
                                    <p class="text-sm text-gray-500">Ulasan pelanggan akan muncul di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-layout>