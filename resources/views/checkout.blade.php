<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout - DroidBox</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #0b0b0b; color: #fff; font-family: 'Segoe UI', sans-serif; }
        .container { max-width: 900px; margin-top: 40px; }
        .placeholder { background: #111; border: 1px solid #222; padding: 20px; border-radius: 8px; }
    </style>
</head>
<body>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Checkout (Placeholder)</h3>
        <a href="/keranjang" class="btn btn-outline-light">Kembali ke Keranjang</a>
    </div>

    <div class="placeholder">
        <p class="mb-2">Halaman checkout sementara — menampilkan item yang dipilih:</p>
        @if(empty($items))
            <div class="alert alert-secondary">Tidak ada item terpilih.</div>
        @else
            <ul>
            @foreach($items as $id => $it)
                <li>{{ $it['name'] }} — Qty: {{ $it['qty'] }} — Rp{{ number_format($it['price'],0,',','.') }}</li>
            @endforeach
            </ul>
        @endif

        <div class="mt-3">
            <button class="btn btn-success">Lanjutkan ke Pembayaran (Dummy)</button>
        </div>
    </div>
</div>
</body>
</html>
