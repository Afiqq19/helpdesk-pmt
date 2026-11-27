<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth; // <--- PENTING: Tambahkan ini agar Auth::id() jalan

class AdminController extends Controller
{
    // TAMPILKAN DAFTAR USER (DENGAN FILTER & SEARCH)
    public function index(Request $request)
    {
        $query = User::query();

        // 1. Logika Pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nipp', 'like', "%{$search}%");
            });
        }

        // 2. Logika Filter Role
        if ($request->has('role') && $request->role != '') {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(10);

        // Data Statistik
        $totalUsers = User::count();
        $technicians = User::where('role', 'technician')->count();

        return view('admin.dashboard', compact('users', 'totalUsers', 'technicians'));
    }

    // SIMPAN USER BARU
    // SIMPAN USER BARU
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:user,technician,supervisor,manager,admin',
            'nipp' => 'required|unique:users,nipp', 
            'unit' => 'required|string',
            'phone' => 'required|numeric', // Validasi No HP Wajib Angka
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'unit' => $request->unit,
            'nipp' => $request->nipp,
            'phone' => $request->phone, // Simpan No HP
        ]);
        return redirect()->back()->with('success', 'Akun berhasil ditambahkan!');
    }

    // HAPUS USER
    public function destroy($id)
    {
        // Validasi: Jangan biarkan Admin menghapus dirinya sendiri
        // PERBAIKAN: Menggunakan Auth::id() yang lebih stabil dan dikenali VS Code
        if (Auth::id() == $id) {
            return redirect()->back()->with('error', 'Anda tidak bisa menghapus akun sendiri!');
        }

        User::destroy($id);
        return redirect()->back()->with('success', 'Akun berhasil dihapus.');
    }
    
    // UPDATE USER
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$id,
            'role' => 'required',
            'unit' => 'required'
        ]);

        $data = $request->except(['password']);
        
        if($request->filled('password')){
            $data['password'] = Hash::make($request->password);
        }
        
        $user->update($data);
        return redirect()->back()->with('success', 'Data akun diperbarui.');
    }
}