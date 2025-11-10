@extends('layouts.diy')

@section('title', 'Edit Barang')

@section('nav-links')
    <a href="{{ route('admin.barang.index') }}">📋 Dashboard Admin</a>
    <a href="{{ route('customer.index') }}">👤 Dashboard Public User</a>
@endsection

@section('content')
<div class="card">
    <h2>✏️ Edit Barang</h2>
    
    <form action="{{ route('admin.barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="nama_barang">Nama Barang *</label>
            <input type="text" name="nama_barang" id="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required>
        </div>

        <div class="form-group">
            <label for="nama_toko">Nama Toko *</label>
            <input type="text" name="nama_toko" id="nama_toko" value="{{ old('nama_toko', $barang->nama_toko) }}" required>
        </div>

        <div class="form-group">
            <label for="harga">Harga Barang (Rp) *</label>
            <input type="number" name="harga" id="harga" value="{{ old('harga', $barang->harga) }}" min="0" step="0.01" required>
        </div>

        <div class="form-group">
            <label for="foto">Foto Barang</label>
            @if($barang->foto)
                <div style="margin-bottom: 1rem;">
                    <img src="{{ asset($barang->foto) }}" alt="{{ $barang->nama_barang }}" style="max-width: 200px; border-radius: 8px;">
                    <p style="color: #999; font-size: 0.875rem;">Foto saat ini</p>
                </div>
            @endif
            <input type="file" name="foto" id="foto" accept="image/*">
            <small style="color: #999; display: block; margin-top: 5px;">Format: JPG, PNG, GIF (Max: 2MB). Kosongkan jika tidak ingin mengubah foto.</small>
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan Barang</label>
            <textarea name="keterangan" id="keterangan" rows="5">{{ old('keterangan', $barang->keterangan) }}</textarea>
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn">💾 Update Barang</button>
            <a href="{{ route('admin.barang.index') }}" class="btn btn-warning">⬅️ Kembali</a>
        </div>
    </form>
</div>
@endsection
