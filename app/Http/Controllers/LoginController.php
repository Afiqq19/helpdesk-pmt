<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index() {
       return view('auth.login');
    }

    public function login(Request $request) {
        // 1. Validasi Input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Coba Login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Ambil role user & ubah ke huruf kecil (antisipasi typo di database: Manager/manager)
            $user = Auth::user();
            $role = strtolower($user->role);

            // --- LOGIKA PENGARAHAN HALAMAN (REDIRECT) ---
            // Disini letak kesalahannya kemarin, role manager belum dicek.
            
            if ($role === 'admin') {
                return redirect()->intended(route('admin.dashboard'));
            }

            // === INI YANG HILANG KEMARIN ===
            if ($role === 'manager') {
                return redirect()->intended(route('manager.dashboard'));
            }
            // ===============================
        
            if ($role === 'supervisor') {
                return redirect()->intended(route('supervisor.dashboard'));
            }

            if ($role === 'technician') {
                return redirect()->intended(route('technician.dashboard'));
            }

            // Jika role tidak dikenali atau role 'user', lempar ke Dashboard User
            return redirect()->intended(route('user.dashboard'));
        }

        // 3. Jika Login Gagal
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}