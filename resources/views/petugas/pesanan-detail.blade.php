@extends('petugas.dashboard')

@section('content')

<style>
.detail-container {
    max-width: 800px;
    background: #000;
    border: 2px solid #fff;
    border-radius: 18px;
    padding: 30px;
    color: #fff;
}

.detail-header {
    border-bottom: 2px solid #333;
    padding-bottom: 20px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.detail-header h2 {
    margin: 0;
}

.back-link {
    color: #0066ff;
    text-decoration: none;
    font-weight: bold;
}

.back-link:hover {
    text-decoration: underline;
}

.detail-section {
    margin-bottom: 20px;
}

.detail-section h3 {
    color: #0066ff;
    font-size: 16px;
    margin-bottom: 10px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #333;
}

.detail-label {
    font-weight: bold;
    color: #aaa;
}

.detail-value {
    color: #fff;
    text-align: right;
}

.product-img {
    width: 200px;
    height: 200px;
    object-fit: cover;
    border-radius: 14px;
    margin-bottom: 15px;
}

.status-badge {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: bold;
    margin-top: 10px;
}

.status-menunggu {
    background: #ff4444;
    color: white;
}

.status-pengiriman {
    background: #ffd000;
    color: #000;
}

.status-selesai {
    background: #00ff4c;
    color: #000;
}

.button-group {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.btn-back {
    background: #333;
    color: #fff;
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

.btn-back:hover {
    background: #555;
}
</style>

<div class="detail-container">
    <div class="detail-header">
        <h2>Detail Pesanan #{{ $pesanan->id }}</h2>
        <a href="{{ route('petugas.pesanan.index') }}" class="back-link">← Kembali</a>
    </div>

    <!-- PRODUK INFO -->
    <div class="detail-section">
        <h3>Informasi Produk</h3>
        <div style="text-align: center; margin-bottom: 15px;">
            <img src="{{ asset('storage/' . $pesanan->produk->gambar) }}" alt="{{ $pesanan->produk->nama }}" class="product-img">
        </div>
        <div class="detail-row">
            <span class="detail-label">Nama Produk</span>
            <span class="detail-value">{{ $pesanan->produk->nama }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Deskripsi</span>
            <span class="detail-value">{{ $pesanan->produk->deskripsi }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Harga Satuan</span>
            <span class="detail-value">Rp{{ number_format($pesanan->produk->harga, 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- PESANAN INFO -->
    <div class="detail-section">
        <h3>Informasi Pesanan</h3>
        <div class="detail-row">
            <span class="detail-label">Total Produk</span>
            <span class="detail-value">{{ $pesanan->total_produk }} pcs</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Harga Total</span>
            <span class="detail-value">Rp{{ number_format($pesanan->harga_total, 0, ',', '.') }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Tanggal Pesan</span>
            <span class="detail-value">{{ $pesanan->created_at->translatedFormat('d F Y H:i') }}</span>
        </div>
    </div>

    <!-- PEMBELI INFO -->
    <div class="detail-section">
        <h3>Informasi Pembeli</h3>
        <div class="detail-row">
            <span class="detail-label">Nama Lengkap</span>
            <span class="detail-value">{{ $pesanan->user->name }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Email</span>
            <span class="detail-value">{{ $pesanan->user->email }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Nomor Handphone</span>
            <span class="detail-value">{{ $pesanan->user->nomor_handphone ?? '-' }}</span>
        </div>
    </div>

    <!-- ALAMAT INFO -->
    <div class="detail-section">
        <h3>Informasi Alamat Pengiriman</h3>
        <div class="detail-row">
            <span class="detail-label">Alamat Lengkap</span>
            <span class="detail-value">{{ $pesanan->user->alamat_lengkap ?? '-' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Kecamatan</span>
            <span class="detail-value">{{ $pesanan->user->kecamatan ?? '-' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Kota</span>
            <span class="detail-value">{{ $pesanan->user->kota ?? '-' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Provinsi</span>
            <span class="detail-value">{{ $pesanan->user->provinsi ?? '-' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Kode Pos</span>
            <span class="detail-value">{{ $pesanan->user->kode_pos ?? '-' }}</span>
        </div>
    </div>

    <!-- CATATAN -->
    @if($pesanan->user->catatan)
    <div class="detail-section">
        <h3>Catatan Tambahan</h3>
        <div style="padding: 15px; background: #111; border-radius: 8px; border-left: 4px solid #0066ff;">
            {{ $pesanan->user->catatan }}
        </div>
    </div>
    @endif

    <!-- STATUS INFO -->
    <div class="detail-section">
        <h3>Status Pesanan</h3>
        <div class="detail-row">
            <span class="detail-label">Status Saat Ini</span>
            <span class="detail-value">
                @if($pesanan->status === 'menunggu')
                    <span class="status-badge status-menunggu">Menunggu</span>
                @elseif($pesanan->status === 'dalam_pengiriman')
                    <span class="status-badge status-pengiriman">Dalam Pengiriman</span>
                @elseif($pesanan->status === 'selesai')
                    <span class="status-badge status-selesai">Selesai</span>
                @endif
            </span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Diperbarui</span>
            <span class="detail-value">{{ $pesanan->updated_at->translatedFormat('d F Y H:i') }}</span>
        </div>
    </div>

    <!-- BUTTONS -->
    <div class="button-group">
        <a href="{{ route('petugas.pesanan.index') }}" class="btn-back">← Kembali ke Daftar Pesanan</a>
    </div>
</div>

@endsection
