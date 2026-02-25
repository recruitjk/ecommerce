@extends('petugas.dashboard')

@section('content')

@if(session('success'))
    <div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif

<style>
.order-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.order-card {
    display: flex;
    background: #000;
    border: 2px solid #fff;
    border-radius: 18px;
    padding: 18px;
    gap: 20px;
}

.order-img img {
    width: 140px;
    height: 140px;
    object-fit: cover;
    border-radius: 14px;
}

.order-info {
    flex: 1;
}

.order-title {
    font-size: 18px;
    font-weight: 700;
}

.order-sub {
    color: #aaa;
    font-size: 14px;
    margin-bottom: 10px;
}

.order-price {
    font-size: 22px;
    font-weight: bold;
}

.order-meta {
    margin-top: 10px;
    font-size: 14px;
}

.order-status {
    min-width: 220px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: flex-end;
    gap: 10px;
}

.status-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    cursor: pointer;
    transition: opacity 0.3s;
}

.status-item:hover {
    opacity: 0.7;
}

.status-item button {
    border: none;
    background: none;
    color: inherit;
    padding: 0;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
}

.dot {
    width: 14px;
    height: 14px;
    border-radius: 50%;
}

.dot.gray {
    background: #666;
}

.dot.red {
    background: #ff4444;
}

.dot.yellow {
    background: #ffd000;
}

.dot.green {
    background: #00ff4c;
}

.detail-link {
    color: red;
    font-weight: bold;
    text-decoration: none;
}

.detail-link:hover {
    text-decoration: underline;
}
</style>

<h2 class="mb-4">KELOLA PESANAN</h2>

@if($pesanans->isEmpty())
    <div class="alert alert-info">Tidak ada pesanan.</div>
@else
<div class="order-list">
    @foreach($pesanans as $pesanan)
    <div class="order-card">
        <div class="order-img">
            <img src="{{ asset('storage/' . $pesanan->produk->gambar) }}" alt="{{ $pesanan->produk->nama }}">
        </div>

        <div class="order-info">
            <div class="order-title">{{ $pesanan->produk->nama }}</div>
            <div class="order-sub">{{ $pesanan->produk->deskripsi }}</div>
            <div>Total Produk : {{ $pesanan->total_produk }}</div>
            <div class="order-price">Rp{{ number_format($pesanan->harga_total, 0, ',', '.') }}</div>
            <div class="order-meta">Pembeli : {{ $pesanan->user->name ?? 'Unknown' }}</div>
        </div>

        <div class="order-status">
            <a href="{{ route('petugas.pesanan.show', $pesanan->id) }}" class="detail-link">DETAIL PESANAN</a>
            <div>
                <form action="{{ route('petugas.pesanan.updateStatus', $pesanan->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="menunggu">
                    <button type="submit" class="status-item" style="border:none;background:none;color:inherit;padding:0;">
                        <span class="dot {{ $pesanan->status === 'menunggu' ? 'red' : 'gray' }}"></span>
                        <span>Menunggu</span>
                    </button>
                </form>

                <form action="{{ route('petugas.pesanan.updateStatus', $pesanan->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="dalam_pengiriman">
                    <button type="submit" class="status-item" style="border:none;background:none;color:inherit;padding:0;">
                        <span class="dot {{ $pesanan->status === 'dalam_pengiriman' ? 'yellow' : 'gray' }}"></span>
                        <span>Dalam Pengiriman</span>
                    </button>
                </form>

                <form action="{{ route('petugas.pesanan.updateStatus', $pesanan->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="selesai">
                    <button type="submit" class="status-item" style="border:none;background:none;color:inherit;padding:0;">
                        <span class="dot {{ $pesanan->status === 'selesai' ? 'green' : 'gray' }}"></span>
                        <span>Selesai</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

@endsection