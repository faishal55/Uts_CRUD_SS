<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // Halaman Katalog Barang untuk Customer
    public function index()
    {
        $barang = Barang::latest()->paginate(12);
        return view('customer.index', compact('barang'));
    }

    // Simpan Pesanan Customer
    public function pesanBarang(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barang,id',
            'nama_barang' => 'required|string',
            'jumlah' => 'required|integer|min:1',
            'keterangan_pesanan' => 'nullable|string',
            'alamat_pengiriman' => 'required|string',
        ]);

        Pesanan::create($request->all());

        return redirect()->route('customer.pesanan')->with('success', 'Pesanan berhasil dibuat! Anda dapat melihatnya di halaman Pesanan Saya.');
    }

    // Halaman Daftar Pesanan Customer
    public function pesananSaya()
    {
        $pesanan = Pesanan::with('barang')->latest()->paginate(10);
        return view('customer.pesanan_saya', compact('pesanan'));
    }

    // Halaman Edit Pesanan
    public function editPesanan($id)
    {
        $pesanan = Pesanan::with('barang')->findOrFail($id);
        return view('customer.edit_pesanan', compact('pesanan'));
    }

    // Update Pesanan
    public function updatePesanan(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
            'keterangan_pesanan' => 'nullable|string',
            'alamat_pengiriman' => 'required|string',
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update($request->only(['jumlah', 'keterangan_pesanan', 'alamat_pengiriman']));

        return redirect()->route('customer.pesanan')->with('success', 'Pesanan berhasil diperbarui!');
    }

    // Hapus Pesanan
    public function hapusPesanan($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->delete();

        return redirect()->route('customer.pesanan')->with('success', 'Pesanan berhasil dihapus!');
    }
}
