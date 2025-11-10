@extends('layouts.diy')

@section('title', 'Katalog Produk DIY')

@section('nav-links')
    <a href="{{ route('customer.pesanan') }}">📦 Pesanan Saya</a>
    <a href="{{ route('admin.barang.index') }}" style="background: rgba(255,255,255,0.2); border: 2px solid white; padding: 0.6rem 1.2rem; border-radius: 8px; font-weight: 600;">
        🔧 Dashboard Admin
    </a>
@endsection

@section('content')
<div class="card">
    <div style="border-left: 5px solid #667eea; padding-left: 1.5rem; margin-bottom: 2rem;">
        <h2 style="margin-bottom: 0.5rem;">👤 Dashboard Public User</h2>
        <p style="color: #666; font-size: 1.1rem; margin-bottom: 0.5rem;">Katalog Produk DIY - Pesan Sekarang!</p>
        <p style="color: #999; font-size: 0.9rem;">Temukan berbagai produk DIY kreatif dari berbagai toko dan pesan langsung</p>
    </div>

    @if($barang->count() > 0)
        <div class="products-grid">
            @foreach($barang as $item)
            <div class="product-card">
                <div class="product-image">
                    @if($item->foto)
                        <img src="{{ asset($item->foto) }}" alt="{{ $item->nama_barang }}">
                    @else
                        <div class="no-image-large">📦</div>
                    @endif
                </div>
                <div class="product-info">
                    <h3>{{ $item->nama_barang }}</h3>
                    <p class="product-shop">🏪 {{ $item->nama_toko }}</p>
                    <p class="product-price">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                    <p class="product-desc">{{ Str::limit($item->keterangan, 80) }}</p>
                    <button onclick="openOrderModal({{ $item->id }}, '{{ $item->nama_barang }}', {{ $item->harga }})" class="btn btn-order">
                        🛒 Pesan Sekarang
                    </button>
                </div>
            </div>
            @endforeach
        </div>

        <div style="margin-top: 2rem;">
            {{ $barang->links() }}
        </div>
    @else
        <div style="text-align: center; padding: 3rem; color: #999;">
            <p style="font-size: 3rem;">🛒</p>
            <p>Belum ada produk tersedia saat ini.</p>
        </div>
    @endif
</div>

<!-- Modal Form Pemesanan -->
<div id="orderModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeOrderModal()">&times;</span>
        <h3 style="color: #667eea; margin-bottom: 1.5rem;">📝 Form Pemesanan</h3>
        
        <form action="{{ route('customer.pesan') }}" method="POST">
            @csrf
            <input type="hidden" name="barang_id" id="order_barang_id">
            
            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" id="order_nama_barang" readonly>
            </div>

            <div class="form-group">
                <label>Harga Satuan</label>
                <input type="text" id="order_harga" readonly>
            </div>

            <div class="form-group">
                <label for="jumlah">Jumlah Barang *</label>
                <input type="number" name="jumlah" id="jumlah" min="1" value="1" required onchange="calculateTotal()">
            </div>

            <div class="form-group">
                <label>Total Harga</label>
                <input type="text" id="total_harga" readonly style="font-weight: bold; color: #667eea; font-size: 1.2rem;">
            </div>

            <div class="form-group">
                <label for="keterangan_pesanan">Keterangan / Pesan untuk Toko</label>
                <textarea name="keterangan_pesanan" id="keterangan_pesanan" rows="3" placeholder="Contoh: Warna merah, ukuran L, dll..."></textarea>
            </div>

            <div class="form-group">
                <label for="alamat_pengiriman">Alamat Pengiriman *</label>
                <textarea name="alamat_pengiriman" id="alamat_pengiriman" rows="3" required placeholder="Masukkan alamat lengkap untuk pengiriman..."></textarea>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn">📦 Kirim Pesanan</button>
                <button type="button" onclick="closeOrderModal()" class="btn btn-warning">❌ Batal</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('extra-css')
<style>
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }
    .product-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        transition: all 0.3s;
    }
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 30px rgba(102, 126, 234, 0.2);
    }
    .product-image {
        width: 100%;
        height: 250px;
        overflow: hidden;
        background: #f8f9fa;
    }
    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s;
    }
    .product-card:hover .product-image img {
        transform: scale(1.1);
    }
    .no-image-large {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        background: linear-gradient(135deg, #f5f5f5, #e0e0e0);
    }
    .product-info {
        padding: 1.5rem;
    }
    .product-info h3 {
        color: #333;
        margin-bottom: 0.5rem;
        font-size: 1.25rem;
    }
    .product-shop {
        color: #667eea;
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
    }
    .product-price {
        color: #667eea;
        font-size: 1.5rem;
        font-weight: bold;
        margin: 0.5rem 0;
    }
    .product-desc {
        color: #666;
        font-size: 0.875rem;
        line-height: 1.5;
        margin-bottom: 1rem;
        min-height: 40px;
    }
    .btn-order {
        width: 100%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .btn-order:hover {
        background: linear-gradient(135deg, #5568d3 0%, #653a8b 100%);
    }
    
    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
        animation: fadeIn 0.3s;
    }
    .modal-content {
        background-color: white;
        margin: 5% auto;
        padding: 2rem;
        border-radius: 12px;
        width: 90%;
        max-width: 600px;
        position: relative;
        animation: slideDown 0.3s;
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes slideDown {
        from { transform: translateY(-50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.3s;
    }
    .close:hover {
        color: #000;
    }
</style>
@endsection

@section('extra-js')
<script>
    let currentPrice = 0;

    function openOrderModal(id, nama, harga) {
        document.getElementById('order_barang_id').value = id;
        document.getElementById('order_nama_barang').value = nama;
        document.getElementById('order_harga').value = 'Rp ' + formatNumber(harga);
        currentPrice = harga;
        document.getElementById('jumlah').value = 1;
        calculateTotal();
        document.getElementById('orderModal').style.display = 'block';
    }

    function closeOrderModal() {
        document.getElementById('orderModal').style.display = 'none';
        document.getElementById('keterangan_pesanan').value = '';
        document.getElementById('alamat_pengiriman').value = '';
    }

    function calculateTotal() {
        const jumlah = parseInt(document.getElementById('jumlah').value) || 1;
        const total = currentPrice * jumlah;
        document.getElementById('total_harga').value = 'Rp ' + formatNumber(total);
    }

    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('orderModal');
        if (event.target == modal) {
            closeOrderModal();
        }
    }
</script>
@endsection
