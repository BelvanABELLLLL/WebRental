<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::all();
        return view('admin.barang.index', compact('barangs'));
    }

    public function create()
    {
        return view('admin.barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'foto' => 'nullable|image|max:2048',
            'link' => 'nullable|string|max:255',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('barangs', 'public');
        }

        Barang::create([
            'nama_barang' => $request->nama_barang,
            'deskripsi' => $request->deskripsi,
            'stok' => $request->stok,
            'harga' => $request->harga,
            'foto' => $fotoPath,
            'link' => $request->link,
        ]);

        return redirect()->route('admin.barang.index');
    }

    public function edit(Barang $barang)
    {
        return view('admin.barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'foto' => 'nullable|image|max:2048',
            'link' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('barangs', 'public');
        } else {
            $fotoPath = $barang->foto;
        }

        $barang->update([
            'nama_barang' => $request->nama_barang,
            'deskripsi' => $request->deskripsi,
            'stok' => $request->stok,
            'harga' => $request->harga,
            'foto' => $fotoPath,
            'link' => $request->link,
        ]);

        return redirect()->route('admin.barang.index');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('admin.barang.index');
    }
}