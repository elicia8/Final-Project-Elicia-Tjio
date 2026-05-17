<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $barangs = Barang::all();
        return view('admin.dashboard', compact('barangs'));
    }
    public function create()
    {
        return view('admin.create');
        }
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);

        return view('admin.edit', compact('barang'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori' => 'required|string',
            'nama' => 'required|string|min:5|max:80',
            'harga' => 'required|integer',
            'jumlah' => 'required|integer',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        $barang = Barang::findOrFail($id);

        $barang->kategori = $request->kategori;
        $barang->nama = $request->nama;
        $barang->harga = $request->harga;
        $barang->jumlah = $request->jumlah;

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('barang', 'public');
            $barang->foto = $path;
        }
        $barang->save();

        return redirect('/admin/dashboard')->with('success', 'Barang berhasil diupdate!');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->foto && file_exists(storage_path('app/public/' . $barang->foto))) {
            unlink(storage_path('app/public/' . $barang->foto));
        }

        $barang->delete();

        return redirect()->back()->with('success', 'Barang berhasil dihapus!');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori' => 'required|string',
            'nama' => 'required|string|min:5|max:80',
            'harga' => 'required|integer',
            'jumlah' => 'required|integer',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:10240'
        ]);

        $path = $request->file('foto')->store('barang', 'public');

        Barang::create([
            'kategori' => $validated['kategori'],
            'nama' => $validated['nama'],
            'harga' => $validated['harga'],
            'jumlah' => $validated['jumlah'],
            'foto' => $path
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Barang berhasil ditambahkan!');
    }
}
