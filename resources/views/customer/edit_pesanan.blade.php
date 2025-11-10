@extends('layouts.diy')

@section('title', 'Edit Pesanan')

@section('nav-links')
    <a href="{{ route('customer.pesanan') }}">📦 Pesanan Saya</a>
    <a href="{{ route('customer.index') }}">🏠 Katalog Produk</a>
@endsection

@section('content')
<div class="card">
    <h2>✏️ Edit Pesanan</h2>
    <p style="color: #666; margin-bottom: 2rem;">Perbarui detail pesanan Anda</p>
    
    <div class="order-info-box">
        <h4 style="color: #667eea; margin-bottom: 1rem;">📦 Detail Barang</h4>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <div>
                <strong>Nama Barang:</strong>
                <p>{{ $pesanan->nama_barang }}</p>
            </div>
            <div>
                <strong>Toko:</strong>
                <p>{{ $pesanan->barang->nama_toko ?? '-' }}</p>
            </div>
            @if($pesanan->barang)
            <div>
                <strong>Harga Satuan:</strong>
                <p>Rp {{ number_format($pesanan->barang->harga, 0, ',', '.') }}</p>
            </div>
            @endif
        </div>
    </div>
    
    <form action="{{ route('customer.pesanan.update', $pesanan->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="jumlah">Jumlah Barang *</label>
            <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah', $pesanan->jumlah) }}" min="1" required>
            @if($pesanan->barang)
            <small style="color: #999; display: block; margin-top: 5px;">
                Total: <strong id="total_display">Rp {{ number_format($pesanan->barang->harga * $pesanan->jumlah, 0, ',', '.') }}</strong>
            </small>
            @endif
        </div>

        <div class="form-group">
            <label for="keterangan_pesanan">Keterangan / Pesan untuk Toko</label>
            <textarea name="keterangan_pesanan" id="keterangan_pesanan" rows="4" placeholder="Contoh: Warna merah, ukuran L, dll...">{{ old('keterangan_pesanan', $pesanan->keterangan_pesanan) }}</textarea>
        </div>

        <div class="form-group">
            <label for="alamat_pengiriman">Alamat Pengiriman *</label>
            <textarea name="alamat_pengiriman" id="alamat_pengiriman" rows="4" required placeholder="Masukkan alamat lengkap untuk pengiriman...">{{ old('alamat_pengiriman', $pesanan->alamat_pengiriman) }}</textarea>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn">💾 Simpan Perubahan</button>
            <a href="{{ route('customer.pesanan') }}" class="btn btn-warning">⬅️ Kembali</a>
        </div>
    </form>
</div>
@endsection

@section('extra-css')
<style>
    .order-info-box {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }
    .order-info-box strong {
        display: block;
        color: #999;
        font-size: 0.875rem;
        margin-bottom: 0.25rem;
    }
    .order-info-box p {
        color: #333;
        font-size: 1.1rem;
        margin: 0;
    }
</style>
@endsection

@section('extra-js')
@if($pesanan->barang)
<script>
    const hargaSatuan = {{ $pesanan->barang->harga }};
    const jumlahInput = document.getElementById('jumlah');
    const totalDisplay = document.getElementById('total_display');

    jumlahInput.addEventListener('input', function() {
        const jumlah = parseInt(this.value) || 1;
        const total = hargaSatuan * jumlah;
        totalDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');
    });
</script>
@endif
@endsection
