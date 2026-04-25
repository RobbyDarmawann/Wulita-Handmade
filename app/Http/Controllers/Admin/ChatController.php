<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil daftar user yang pernah chat (Cara anti-error SQL Strict Mode)
        // Kita ambil ID pesan terakhir dari tiap user, lalu load datanya.
        $chatLists = Message::with('user')
            ->whereIn('id', function($query) {
                $query->selectRaw('MAX(id)')->from('messages')->groupBy('user_id');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // 2. Jika ada user yang dipilih di sidebar
        $activeUser = null;
        $messages = [];
        
        if ($request->has('user_id')) {
            $activeUser = User::findOrFail($request->user_id);
            
            // Tambahkan with('product') agar Admin tahu user nanya produk apa
            $messages = Message::with('product')
                ->where('user_id', $request->user_id)
                ->orderBy('created_at', 'asc')
                ->get();
            
            // Tandai sudah dibaca
            Message::where('user_id', $request->user_id)
                   ->where('is_from_admin', false)
                   ->update(['is_read' => true]);
        }

        return view('admin.chat.index', compact('chatLists', 'activeUser', 'messages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'message' => 'required',
        ]);

        Message::create([
            'user_id' => $request->user_id,
            'message' => $request->message,
            'is_from_admin' => true, // Admin yang mengirim
        ]);

        return back();
    }
}