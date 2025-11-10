@extends('layouts.diy')

@section('title', 'Pesanan Saya')

@section('nav-links')
    <a href="{{ route('customer.index') }}">🏠 Katalog Produk</a>
    <a href="{{ route('admin.barang.index') }}" style="background: rgba(255,255,255,0.2); border: 2px solid white; padding: 0.6rem 1.2rem; border-radius: 8px; font-weight: 600;">
        🔧 Dashboard Admin
    </a>
@endsection

@section('content')
<div class="card">
    <div style="border-left: 5px solid #667eea; padding-left: 1.5rem; margin-bottom: 2rem;">
        <h2 style="margin-bottom: 0.5rem;">📦 Pesanan Saya</h2>
        <p style="color: #666; font-size: 1.1rem; margin-bottom: 0.5rem;">Kelola pesanan Anda</p>
        <p style="color: #999; font-size: 0.9rem;">Anda dapat mengedit atau menghapus pesanan yang sudah dibuat</p>
    </div>

    @if($pesanan->count() > 0)
        <div class="pesanan-grid">
            @foreach($pesanan as $item)
            <div class="pesanan-card">
                <div class="pesanan-header">
                    <div>
                        <h3>{{ $item->nama_barang }}</h3>
                        <p class="pesanan-date">📅 {{ $item->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="pesanan-badge">
                        Pesanan #{{ $item->id }}
                    </div>
                </div>
                
                <div class="pesanan-body">
                    <div class="pesanan-info">
                        <div class="info-item">
                            <span class="info-label">🏪 Toko:</span>
                            <span class="info-value">{{ $item->barang->nama_toko ?? '-' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">📊 Jumlah:</span>
                            <span class="info-value">{{ $item->jumlah }} pcs</span>
                        </div>
                        @if($item->barang)
                        <div class="info-item">
                            <span class="info-label">💰 Harga Satuan:</span>
                            <span class="info-value">Rp {{ number_format($item->barang->harga, 0, ',', '.') }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">💵 Total:</span>
                            <span class="info-value" style="font-weight: bold; color: #667eea;">
                                Rp {{ number_format($item->barang->harga * $item->jumlah, 0, ',', '.') }}
                            </span>
                        </div>
                        @endif
                    </div>

                    @if($item->keterangan_pesanan)
                    <div class="pesanan-keterangan">
                        <strong>📝 Keterangan:</strong>
                        <p>{{ $item->keterangan_pesanan }}</p>
                    </div>
                    @endif

                    <div class="pesanan-alamat">
                        <strong>📍 Alamat Pengiriman:</strong>
                        <p>{{ $item->alamat_pengiriman }}</p>
                    </div>
                </div>

                <div class="pesanan-actions">
                    <a href="{{ route('customer.pesanan.edit', $item->id) }}" class="btn btn-warning btn-sm">
                        ✏️ Edit Pesanan
                    </a>
                    <form action="{{ route('customer.pesanan.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            🗑️ Hapus
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <div style="margin-top: 2rem;">
            {{ $pesanan->links() }}
        </div>
    @else
        <div style="text-align: center; padding: 3rem; color: #999;">
            <p style="font-size: 3rem;">📦</p>
            <p style="font-size: 1.2rem; margin-bottom: 0.5rem;">Belum ada pesanan</p>
            <p style="margin-bottom: 1.5rem;">Silakan pesan produk dari katalog terlebih dahulu</p>
            <a href="{{ route('customer.index') }}" class="btn">🛍️ Lihat Katalog Produk</a>
        </div>
    @endif
</div>
@endsection

@section('extra-css')
<style>
    .pesanan-grid {
        display: grid;
        gap: 1.5rem;
        margin-top: 1.5rem;
    }
    .pesanan-card {
        background: white;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s;
    }
    .pesanan-card:hover {
        border-color: #667eea;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
        transform: translateY(-3px);
    }
    .pesanan-header {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        padding: 1.25rem;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        border-bottom: 2px solid #e0e0e0;
    }
    .pesanan-header h3 {
        color: #667eea;
        margin-bottom: 0.25rem;
        font-size: 1.25rem;
    }
    .pesanan-date {
        color: #999;
        font-size: 0.875rem;
        margin: 0;
    }
    .pesanan-badge {
        background: #667eea;
        color: white;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
    }
    .pesanan-body {
        padding: 1.25rem;
    }
    .pesanan-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .info-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }
    .info-label {
        color: #999;
        font-size: 0.875rem;
    }
    .info-value {
        color: #333;
        font-weight: 500;
        font-size: 1rem;
    }
    .pesanan-keterangan,
    .pesanan-alamat {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 8px;
        margin-top: 1rem;
    }
    .pesanan-keterangan strong,
    .pesanan-alamat strong {
        display: block;
        color: #667eea;
        margin-bottom: 0.5rem;
    }
    .pesanan-keterangan p,
    .pesanan-alamat p {
        margin: 0;
        color: #555;
        line-height: 1.6;
    }
    .pesanan-actions {
        padding: 1rem 1.25rem;
        background: #f8f9fa;
        border-top: 2px solid #e0e0e0;
        display: flex;
        gap: 0.75rem;
        justify-content: flex-end;
    }
    .btn-sm {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
    }
</style>
@endsection
