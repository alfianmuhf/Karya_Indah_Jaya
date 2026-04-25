<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Transaksi;
use App\Models\Barang;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with('barang')->orderBy('tanggal_pesanan', 'desc')->get();
        return view('admin.transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        // Get active barangs
        $barangs = Barang::where('status_barang', true)->where('hapus_barang', false)->get();
        return view('admin.transaksi.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_barang' => 'required|exists:barang,id_barang',
            'nama_pembeli' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'alamat' => 'required|string',
            'jumlah_pesanan' => 'required|integer|min:1',
            'nominal_pembayaran' => 'required|integer|min:0',
            'tanggal_pesanan' => 'required|date',
        ]);

        $barang = Barang::findOrFail($validated['id_barang']);
        $total_pembayaran = $barang->harga_barang * $validated['jumlah_pesanan'];
        
        $nominal_pembayaran = $validated['nominal_pembayaran'];
        $hutang = 0;
        $status_pembayaran = false;

        if ($nominal_pembayaran >= $total_pembayaran) {
            $status_pembayaran = true;
            $kembalian = $nominal_pembayaran - $total_pembayaran;
        } else {
            $hutang = $total_pembayaran - $nominal_pembayaran;
        }

        $transaksi = Transaksi::create([
            'id_barang' => $validated['id_barang'],
            'nama_pembeli' => $validated['nama_pembeli'],
            'telephone' => $validated['telephone'],
            'alamat' => $validated['alamat'],
            'jumlah_pesanan' => $validated['jumlah_pesanan'],
            'total_pembayaran' => $total_pembayaran,
            'tanggal_pesanan' => $validated['tanggal_pesanan'],
            'status_pembayaran' => $status_pembayaran,
            'hutang' => $hutang,
        ]);

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil ditambahkan');
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load('barang');
        return view('admin.transaksi.show', compact('transaksi'));
    }

    public function edit(Transaksi $transaksi)
    {
        $barangs = Barang::where('status_barang', true)->where('hapus_barang', false)->get();
        return view('admin.transaksi.edit', compact('transaksi', 'barangs'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'id_barang' => 'required|exists:barang,id_barang',
            'nama_pembeli' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'alamat' => 'required|string',
            'jumlah_pesanan' => 'required|integer|min:1',
            'tanggal_pesanan' => 'required|date',
        ]);

        $barang = Barang::findOrFail($validated['id_barang']);
        
        // Calculate how much they have paid so far
        $sudah_dibayar = $transaksi->total_pembayaran - $transaksi->hutang;
        
        // Calculate new total
        $new_total_pembayaran = $barang->harga_barang * $validated['jumlah_pesanan'];
        
        $new_hutang = $new_total_pembayaran - $sudah_dibayar;
        $status_pembayaran = false;

        if ($new_hutang <= 0) {
            $status_pembayaran = true;
            $new_hutang = 0;
        }

        $transaksi->update([
            'id_barang' => $validated['id_barang'],
            'nama_pembeli' => $validated['nama_pembeli'],
            'telephone' => $validated['telephone'],
            'alamat' => $validated['alamat'],
            'jumlah_pesanan' => $validated['jumlah_pesanan'],
            'total_pembayaran' => $new_total_pembayaran,
            'tanggal_pesanan' => $validated['tanggal_pesanan'],
            'status_pembayaran' => $status_pembayaran,
            'hutang' => $new_hutang,
        ]);

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil diubah');
    }

    public function bayarHutang(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'nominal_bayar' => 'required|integer|min:1'
        ]);

        $sisa_hutang = $transaksi->hutang - $validated['nominal_bayar'];
        $status_pembayaran = false;

        if ($sisa_hutang <= 0) {
            $sisa_hutang = 0;
            $status_pembayaran = true;
        }

        $transaksi->update([
            'hutang' => $sisa_hutang,
            'status_pembayaran' => $status_pembayaran
        ]);

        return redirect()->back()->with('success', 'Pembayaran berhasil ditambahkan!');
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return redirect()->route('admin.transaksi.index')->with('success', 'Data transaksi berhasil dihapus');
    }
}
