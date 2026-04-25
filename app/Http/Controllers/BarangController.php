<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use Illuminate\Support\Facades\Storage;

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
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga_barang' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $path = $request->file('gambar')->store('barang', 'public');

        Barang::create([
            'nama_barang' => $validated['nama_barang'],
            'harga_barang' => $validated['harga_barang'],
            'satuan' => $validated['satuan'],
            'gambar' => $path,
            'status_barang' => true,
            'hapus_barang' => false,
        ]);

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function edit(Barang $barang)
    {
        if ($barang->hapus_barang) abort(404);
        return view('admin.barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga_barang' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = [
            'nama_barang' => $validated['nama_barang'],
            'harga_barang' => $validated['harga_barang'],
            'satuan' => $validated['satuan'],
        ];

        if ($request->hasFile('gambar')) {
            if ($barang->gambar) {
                Storage::disk('public')->delete($barang->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('barang', 'public');
        }

        $barang->update($data);

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil diubah');
    }

    public function destroy(Barang $barang)
    {
        // Check if used in transactions
        if ($barang->transaksi()->count() > 0) {
            $barang->update(['hapus_barang' => true, 'status_barang' => false]);
            return redirect()->route('admin.barang.index')->with('warning', 'Barang tidak dapat di hapus, tapi di nonaktifkan');
        }

        // Delete image if exists
        if ($barang->gambar) {
            Storage::disk('public')->delete($barang->gambar);
        }
        $barang->delete();

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil di hapus');
    }

    public function toggleStatus(Barang $barang)
    {
        $barang->update(['status_barang' => !$barang->status_barang]);
        return redirect()->route('admin.barang.index')->with('success', 'Status Barang Berhasil di Ubah');
    }

    public function restore(Barang $barang)
    {
        $barang->update(['hapus_barang' => false]);
        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil dikembalikan');
    }
}
