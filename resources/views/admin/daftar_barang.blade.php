@extends('layouts.diy')

@section('title', 'Daftar Barang - Admin')

@section('nav-links')
    <a href="{{ route('customer.index') }}">👤 Dashboard Public User</a>
    <a href="{{ route('admin.barang.create') }}">➕ Tambah Barang</a>
@endsection

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2>Dashboard Admin</h2>
            <p style="color: #666; margin-top: 0.5rem;">Kelola produk dengan fitur Edit dan Hapus</p>
        </div>
        <a href="{{ route('admin.barang.create') }}" class="btn">➕ Tambah Barang Baru</a>
    </div>

    @if($barang->count() > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Barang</th>
                        <th>Toko</th>
                        <th>Harga</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($barang as $item)
                    <tr>
                        <td>
                            @if($item->foto)
                                <img src="{{ asset($item->foto) }}" alt="{{ $item->nama_barang }}" class="product-thumbnail">
                            @else
                                <div class="no-image">📷</div>
                            @endif
                        </td>
                        <td><strong>{{ $item->nama_barang }}</strong></td>
                        <td>{{ $item->nama_toko }}</td>
                        <td><strong>Rp {{ number_format($item->harga, 0, ',', '.') }}</strong></td>
                        <td>{{ Str::limit($item->keterangan, 50) }}</td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.barang.edit', $item->id) }}" class="btn btn-warning btn-sm">✏️ Edit</a>
                                <form action="{{ route('admin.barang.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">🗑️ Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 2rem;">
            {{ $barang->links() }}
        </div>
    @else
        <div style="text-align: center; padding: 3rem; color: #999;">
            <p style="font-size: 3rem;">📦</p>
            <p>Belum ada barang. Silakan tambah barang baru!</p>
            <a href="{{ route('admin.barang.create') }}" class="btn" style="margin-top: 1rem;">➕ Tambah Barang</a>
        </div>
    @endif
</div>
@endsection

@section('extra-css')
<style>
    .table-responsive {
        overflow-x: auto;
    }
    .table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }
    .table th {
        background: #f8f9fa;
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        border-bottom: 2px solid #667eea;
    }
    .table td {
        padding: 1rem;
        border-bottom: 1px solid #e0e0e0;
        vertical-align: middle;
    }
    .table tr:hover {
        background: #f8f9fa;
    }
    .product-thumbnail {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
    }
    .no-image {
        width: 80px;
        height: 80px;
        background: #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 2rem;
    }
    .btn-sm {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
    }
</style>
@endsection
