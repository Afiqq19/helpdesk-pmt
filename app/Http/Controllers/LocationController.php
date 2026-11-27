<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;

class LocationController extends Controller
{
    // Tampilkan Halaman Master Lokasi
    public function index()
    {
        $locations = Location::latest()->paginate(10);
        return view('admin.locations.index', compact('locations'));
    }

    // Simpan Lokasi Baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:locations,name|max:255'
        ]);

        Location::create([
            'name' => $request->name
        ]);

        return redirect()->back()->with('success', 'Lokasi berhasil ditambahkan.');
    }

    // Hapus Lokasi
    public function destroy($id)
    {
        Location::destroy($id);
        return redirect()->back()->with('success', 'Lokasi berhasil dihapus.');
    }
}