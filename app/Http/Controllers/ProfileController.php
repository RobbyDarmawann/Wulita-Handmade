<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile.index', ['user' => auth()->user()]);
    }

    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        // Email tidak dimasukkan ke dalam update agar aman
        auth()->user()->update($request->only('name', 'phone', 'address'));
        
        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui!');
    }

    public function membership()
    {
        $user = auth()->user();
        // Hitung total pesanan selesai
        $completedOrders = $user->orders()->where('status', 'pesanan selesai')->count();
        
        return view('profile.membership', compact('user', 'completedOrders'));
    }
    // Tampilkan Halaman Ganti Password
    public function passwordEdit()
    {
        return view('profile.password');
    }

    public function passwordUpdate(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        auth()->user()->update(['password' => Hash::make($request->password)]);
        return redirect()->route('profile.index')->with('success', 'Password berhasil diubah!');
    }
}