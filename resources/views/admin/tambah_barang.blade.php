@extends('layouts.diy')

@section('title', 'Dashboard Admin - Tambah Barang')

@section('nav-links')
    <a href="{{ route('admin.barang.index') }}">📋 Dashboard Admin</a>
    <a href="{{ route('customer.index') }}">👤 Dashboard Public User</a>
@endsection

@section('content')
<div class="card">
    <h2>📦 Tambah Barang Baru</h2>
    
    <form action="{{ route('admin.barang.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label for="nama_barang">Nama Barang *</label>
            <input type="text" name="nama_barang" id="nama_barang" value="{{ old('nama_barang') }}" required>
        </div>

        <div class="form-group">
            <label for="nama_toko">Nama Toko *</label>
            <input type="text" name="nama_toko" id="nama_toko" value="{{ old('nama_toko') }}" required>
        </div>

        <div class="form-group">
            <label for="harga">Harga Barang (Rp) *</label>
            <input type="number" name="harga" id="harga" value="{{ old('harga') }}" min="0" step="0.01" required>
        </div>

        <div class="form-group">
            <label for="foto">Foto Barang</label>
            <input type="file" name="foto" id="foto" accept="image/*">
            <small style="color: #999; display: block; margin-top: 5px;">Format: JPG, PNG, GIF (Max: 2MB)</small>
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan Barang</label>
            <textarea name="keterangan" id="keterangan" rows="5">{{ old('keterangan') }}</textarea>
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn">💾 Simpan Barang</button>
            <a href="{{ route('admin.barang.index') }}" class="btn btn-warning">📋 Lihat Daftar Barang</a>
        </div>
    </form>
</div>
@endsection
