<x-admin-layout>
    <div class="py-6 px-4 sm:px-6 lg:px-8 h-[calc(100vh-100px)]">
        
        <div class="max-w-6xl mx-auto bg-white rounded-3xl shadow-2xl border border-gray-200 flex overflow-hidden h-full">
            
            <div class="w-1/3 border-r border-gray-100 flex flex-col bg-gray-50/50">
                <div class="p-5 border-b border-gray-100 bg-white flex justify-between items-center">
                    <h2 class="font-black text-xl text-gray-900">Obrolan Masuk</h2>
                </div>

                <div class="flex-grow overflow-y-auto">
                    @forelse($chatLists as $chat)
                        <a href="{{ route('admin.chat.index', ['user_id' => $chat->user_id]) }}" 
                           class="flex items-center gap-4 p-4 hover:bg-white transition-all border-b border-gray-50 {{ isset($activeUser) && $activeUser->id == $chat->user_id ? 'bg-white border-l-4 border-l-amber-600' : '' }}">
                            <div class="w-12 h-12 rounded-full bg-amber-900 flex items-center justify-center text-white font-bold text-lg shadow-sm">
                                {{ substr($chat->user->name, 0, 1) }}
                            </div>
                            <div class="flex-grow min-w-0">
                                <div class="flex justify-between items-center mb-1">
                                    <h3 class="font-bold text-gray-900 truncate">{{ $chat->user->name }}</h3>
                                    <span class="text-[10px] text-gray-400">{{ $chat->created_at->format('H:i') }}</span>
                                </div>
                                <p class="text-xs text-gray-500 truncate">{{ $chat->message }}</p>
                            </div>
                        </a>
                    @empty
                        <div class="p-10 text-center text-gray-400 text-sm italic">Belum ada obrolan.</div>
                    @endforelse
                </div>
            </div>

            <div class="flex-grow flex flex-col bg-white">
                @if($activeUser)
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-4 bg-white/80 backdrop-blur-md sticky top-0 z-10">
                        <div class="w-10 h-10 rounded-full bg-amber-700 text-white flex items-center justify-center font-bold">
                            {{ substr($activeUser->name, 0, 1) }}
                        </div>
                        <div>
                            <h2 class="font-bold text-gray-900">{{ $activeUser->name }}</h2>
                            <p class="text-[10px] text-green-500 font-bold uppercase tracking-widest">Pelanggan Aktif</p>
                        </div>
                    </div>

                    <div class="flex-grow overflow-y-auto p-6 space-y-4 bg-gray-50/30" id="chatArea">
                        @foreach($messages as $msg)
                            @if($msg->is_from_admin)
                                <div class="flex justify-end">
                                    <div class="bg-amber-900 text-white px-5 py-3 rounded-2xl rounded-tr-none max-w-[70%] shadow-lg shadow-amber-900/10">
                                        <p class="text-sm leading-relaxed">{{ $msg->message }}</p>
                                        <p class="text-[9px] text-amber-200 mt-1 text-right">{{ $msg->created_at->format('H:i') }}</p>
                                    </div>
                                </div>
                            @else
                                <div class="flex justify-start">
                                    <div class="bg-white border border-gray-100 px-5 py-3 rounded-2xl rounded-tl-none max-w-[70%] shadow-sm">
                                        
                                        @if($msg->product)
                                            <a href="{{ route('product.show', $msg->product->slug) }}" target="_blank" class="block bg-gray-50 hover:bg-amber-50 rounded-xl p-2 mb-3 border border-gray-200 hover:border-amber-200 transition-colors group">
                                                <div class="flex items-center gap-3">
                                                    <img src="{{ Storage::url($msg->product->image) }}" class="w-12 h-12 rounded-lg object-cover border border-gray-200 shadow-sm">
                                                    <div>
                                                        <p class="text-[9px] text-gray-400 group-hover:text-amber-600 uppercase font-bold tracking-wider transition-colors">Bertanya tentang:</p>
                                                        <p class="text-xs font-black text-gray-800 line-clamp-1 mt-0.5">{{ $msg->product->name }}</p>
                                                        <p class="text-[10px] text-amber-600 font-bold mt-1">Cek Detail &rarr;</p>
                                                    </div>
                                                </div>
                                            </a>
                                        @endif

                                        <p class="text-sm leading-relaxed text-gray-800">{{ $msg->message }}</p>
                                        <p class="text-[9px] text-gray-400 mt-1">{{ $msg->created_at->format('H:i') }}</p>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <div class="p-4 bg-white border-t border-gray-100">
                        <form action="{{ route('admin.chat.store') }}" method="POST" class="flex items-end gap-3">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $activeUser->id }}">
                            <div class="flex-grow">
                                <textarea name="message" rows="1" placeholder="Ketik balasan untuk {{ $activeUser->name }}..." required
                                          class="w-full bg-gray-100 border-none focus:ring-2 focus:ring-amber-500 rounded-2xl px-5 py-3 text-sm outline-none resize-none"
                                          oninput="this.style.height = ''; this.style.height = this.scrollHeight + 'px'"></textarea>
                            </div>
                            <button type="submit" class="bg-amber-900 text-white p-3.5 rounded-full hover:bg-amber-800 transition shadow-lg">
                                <svg class="w-5 h-5 rotate-90" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path></svg>
                            </button>
                        </form>
                    </div>

                @else
                    <div class="flex-grow flex flex-col items-center justify-center p-12 text-center bg-gray-50/20">
                        <div class="w-20 h-20 bg-amber-50 text-amber-200 rounded-full flex items-center justify-center mb-6">
                            <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-2">Pilih Obrolan</h3>
                        <p class="text-sm text-gray-400 max-w-xs">Silakan pilih salah satu pelanggan di sebelah kiri untuk membalas pesan mereka.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>

    <script>
        const chatArea = document.getElementById('chatArea');
        if(chatArea) chatArea.scrollTop = chatArea.scrollHeight;
    </script>
</x-admin-layout>