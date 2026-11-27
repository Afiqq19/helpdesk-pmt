<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Validasi (Hapus email & nipp dari validasi required karena readonly)
        $request->validate([
            'name'   => 'required|string|max:255',
            'phone'  => 'nullable|string|max:15',
            'unit'   => 'nullable|string|max:100',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Tambahkan mimes
        ]);

        // Update Data yang Boleh Diubah User
        $user->name  = $request->name;
        $user->phone = $request->phone;
        $user->unit  = $request->unit;
        
        // PENTING: Email & NIPP tidak di-update di sini agar aman (Readonly di view saja tidak cukup)

        // Upload Foto Baru
        if ($request->hasFile('avatar')) {
            // Hapus foto lama jika ada
            if ($user->avatar && Storage::exists('public/' . $user->avatar)) {
                Storage::delete('public/' . $user->avatar);
            }
            
            // Simpan foto baru (pastikan folder avatars ada)
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        // Ganti Password
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:6|confirmed',
            ]);
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}