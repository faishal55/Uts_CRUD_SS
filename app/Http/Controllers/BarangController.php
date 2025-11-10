<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    // Halaman Daftar Barang (Admin)
    public function index()
    {
        $barang = Barang::latest()->paginate(10);
        return view('admin.daftar_barang', compact('barang'));
    }

    // Halaman Form Tambah Barang (Admin)
    public function create()
    {
        return view('admin.tambah_barang');
    }

    // Simpan Barang Baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'nama_toko' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'keterangan' => 'nullable|string',
        ]);

        $data = $request->only(['nama_barang', 'nama_toko', 'harga', 'keterangan']);

        // Upload foto jika ada
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('public/barang', $filename);
            $data['foto'] = 'storage/barang/' . $filename;
        }

        Barang::create($data);

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    // Halaman Form Edit Barang
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('admin.edit_barang', compact('barang'));
    }

    // Update Barang
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'nama_toko' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'keterangan' => 'nullable|string',
        ]);

        $barang = Barang::findOrFail($id);
        $data = $request->only(['nama_barang', 'nama_toko', 'harga', 'keterangan']);

        // Upload foto baru jika ada
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($barang->foto && file_exists(public_path($barang->foto))) {
                unlink(public_path($barang->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('public/barang', $filename);
            $data['foto'] = 'storage/barang/' . $filename;
        }

        $barang->update($data);

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil diperbarui!');
    }

    // Hapus Barang
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        // Hapus foto jika ada
        if ($barang->foto && file_exists(public_path($barang->foto))) {
            unlink(public_path($barang->foto));
        }

        $barang->delete();

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil dihapus!');
    }
}
